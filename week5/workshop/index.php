<?php
require_once 'functions.php';
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$levelStmt = $pdo->query('SELECT LevelID, LevelName FROM CourseLevel ORDER BY LevelID');
$levels = $levelStmt->fetchAll();

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course c INNER JOIN CourseLevel l ON c.LevelID = l.LevelID';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.CourseName, c.Description, c.ImageURL, c.ImageAlt, c.CourseImage, c.DurationWeeks, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$coursesForHelpers = array_map(
    function ($r) {
        $imgSrc = '';
        if (!empty($r['CourseImage'])) {
            $imgSrc = 'uploads/' . rawurlencode($r['CourseImage']);
        } elseif (!empty($r['ImageURL'])) {
            $imgSrc = $r['ImageURL'];
        }

        return [
            'title' => $r['CourseName'],
            'description' => $r['Description'] ?? '',
            'image' => $imgSrc,
            'alt' => !empty($r['ImageAlt']) ? $r['ImageAlt'] : $r['CourseName'],
            'category' => [
                'Level' => $r['LevelName'],
                'Length' => (int) $r['DurationWeeks'],
            ],
        ];
    },
    $rows
);

$beginnerCourses = getCoursesByLevel($coursesForHelpers, 'Beginner');
$courseSummaries = getCourseSummaries($coursesForHelpers);
$totalWeeks = getTotalWeeks($coursesForHelpers);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Study Space</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Study Space</h1>
        <nav aria-label="main navigation">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#course">Courses</a></li>
                <li><a href="#resource">Resources</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>
    </header>
    <div class="page">
        <main>
            <section id="home">
                <h2>Welcome Students to Study Space</h2>
                <p>Study Space provides Professional Tutoring with online class, notes, resources and course related resources for BCS.</p>
            </section>

            <section id="course">
                <h2>Popular Courses</h2>
                <p><a href="add.php">Add Course</a></p>

                <form method="get" action="index.php">
                    <input type="search" name="q" placeholder="Search" value="<?= htmlspecialchars($search) ?>">

                    <select name="filter">
                        <option value="">All</option>
                        <?php foreach ($levels as $lvl): ?>
                            <option value="<?= (int) $lvl['LevelID'] ?>" <?= ($filter === (string) $lvl['LevelID']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lvl['LevelName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Search</button>
                    <a href="index.php">Reset</a>
                </form>

                <?php if (!$rows): ?>
                    <p>No records found.</p>
                <?php endif; ?>
                <?php foreach ($rows as $row): ?>
                    <article>
                        <?php if (!empty($row['CourseImage'])): ?>
                            <img src="uploads/<?= rawurlencode($row['CourseImage']) ?>" alt="<?= htmlspecialchars(!empty($row['ImageAlt']) ? $row['ImageAlt'] : $row['CourseName']) ?>" style="max-width: 35%; height: auto;">
                        <?php elseif (!empty($row['ImageURL'])): ?>
                            <img src="<?= htmlspecialchars($row['ImageURL']) ?>" alt="<?= htmlspecialchars(!empty($row['ImageAlt']) ? $row['ImageAlt'] : $row['CourseName']) ?>" style="max-width: 35%; height: auto;">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($row['CourseName']) ?></h3>
                        <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
                        <span>Level: <?= htmlspecialchars($row['LevelName']) ?> | Duration: <?= htmlspecialchars(formatDuration((int) $row['DurationWeeks'])) ?></span>
                        <div>
                            <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>

                <nav aria-label="Pagination">
                <?php
                for ($i = 1; $i <= $totalPages; $i++) {
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }
                    $url = 'index.php?' . http_build_query($linkParams);
                    echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                }
                ?>
                </nav>
            </section>

            <section id="beginner-courses">
                <h2>Beginner Courses</h2>
                <?php foreach ($beginnerCourses as $course): ?>
                    <article>
                        <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" style="max-width: 35%; height: auto;">
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                        <span>Level: <?= htmlspecialchars($course["category"]["Level"]) ?> | Duration: <?= htmlspecialchars($course["category"]["Length"]) ?></span>
                    </article>
                <?php endforeach; ?>
            </section>

            <section id="course-summary">
                <h2>Course at a glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p><strong>Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></strong></p>
            </section>
            
            <section id="resource">
                <h2>Study Resorces</h2>
                <p>Useful materials are provided below.</p>

                <figure>
                    <img src="https://imgs.search.brave.com/TkaUw06hS-dxc49S0SK9DrC6ORcZha3ZxuEqS9OZTdg/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/a2VlbmVzeXN0ZW1z/LmNvbS93cC1jb250/ZW50L3VwbG9hZHMv/ZnVsbC1zdGFjay1k/ZXZlbG9wbWVudC13/aGF0LWl0LWlzLWFu/ZC13aHktaXQtbWF0/dGVycy1mb3ItZXZl/X19mdWxsLXN0YWNr/LWRldmVsb3Blci13/OTAwLmpwZw" alt="Full Stack Resorces">
                    <figcaption>Full Stack Development</figcaption>
                </figure>

                <figure>
                    <img src="https://imgs.search.brave.com/JOXtVkvo-TRWfASproFy6yS31vzbnp6x6KkJhDsw3VU/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9tZW5n/LnVpYy5lZHUvd3At/Y29udGVudC91cGxv/YWRzL3NpdGVzLzEw/MTkvMjAyMy8xMi9V/SUMtTUVORy1BSS1H/cmFwaGljLTEwOTB4/MTA5MC5qcGc" alt="AI Resorces">
                    <figcaption>Concept and Technologies of AI</figcaption>
                </figure>

                <figure>
                    <img src="https://imgs.search.brave.com/ZZ46cxxUREuZVLT47D1Q6Q7JY-qn03S8MG1mTLLarkw/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9tZWRp/YS5pc3RvY2twaG90/by5jb20vaWQvMTMz/NDc2ODE5MC92ZWN0/b3Ivb29wLW9iamVj/dC1vcmllbnRlZC1w/cm9ncmFtbWluZy1h/Y3JvbnltLmpwZz9z/PTYxMng2MTImdz0w/Jms9MjAmYz1zckNv/UHZLOGVnaWxrbDVq/ZU5OVnExZGNqcGdn/akVBcmI2eFBhZ1pJ/ZFAwPQ" alt="OOP Resorces">
                    <figcaption>Object Oreinted Programming</figcaption>
                </figure>
            </section>

            <section id="media">
                <h2>Multimedia Learning</h2>

                <video src=".\istockphoto-2254515167-640_adpp_is.mp4" controls width="100%">
                </video>

                <p>Watch the short introductory video on "Full Stack Development".</p>

                <audio src=".\Computer_science.ogg" controls></audio>

                <p>Listen to our latest podcast episode on “Full Stack Development”.</p>
            </section>

        </main>
        <aside id="sidebar">
            <h2>Quick Links</h2>
            <nav aria-label="sidebar navigation">
                <ul>
                    <li><a href="#home">Home Overview</a></li>
                    <li><a href="#course">All Courses</a></li>
                    <li><a href="#resource">Resources Library</a></li>
                    <li><a href="#media">Multimedia Hub</a></li>
                    <li><a href="#about">About Study Space</a></li>
                </ul>
            </nav>

            <h3>About the Platform</h3>
            <p>Study Space is a free, open‑access learning hub for BCS students. </p>
            <ul>
                <li>Downloadable lecture notes</li>
                <li>Interactive coding Space</li>
                <li>Discussion with Tutors</li>
                <li>Video and Audio of Courses</li>
            </ul>

            <h3>Helpful Resources</h3>
            <p>Explore these external guides to deepen your knowledge:</p>
            <ul>
                <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML">MDN HTML Reference</a></li>
                <li><a href="https://www.w3schools.com/css/">CSS Tutorial – W3Schools</a></li>
                <li><a href="https://www.freecodecamp.org/">FreeCodeCamp – Full‑Stack Curriculum</a></li>
                <li><a href="https://www.coursera.org/learn/machine-learning">Coursera: Machine Learning</a></li>
            </ul>
        </aside>
    </div>
    <footer>
        <p>© 2026 Study Space – All Rights Reserved</p>
    </footer>
</body>
</html>