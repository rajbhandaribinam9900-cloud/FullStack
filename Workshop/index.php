<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Full Stack Development",
        "description" => "Learn Full Stack Development with the best Professors.",
        "image" => "https://imgs.search.brave.com/wIZmNjrE9NUrJurjQjORyRosvH8d8qYxVG4qa4-3VRk/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/aW50dXouY29tL3dw/LWNvbnRlbnQvdXBs/b2Fkcy8yMDI2LzA1/L0J1aWxkaW5nLWJs/b2Nrcy1vZi1mdWxs/LXN0YWNrLWRldmVs/b3BtZW50LS0xMDI0/eDc2Ni53ZWJw",
        "alt" => "Full Stack Development illustration",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Object Oriented Programming",
        "description" => "Learn Object Oriented Programming with the best Professors.",
        "image" => "https://imgs.search.brave.com/--NllNpYpyrNZuXixraAx7C9hQIFxvq80m4q1SBLLT4/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9pLnBp/bmltZy5jb20vb3Jp/Z2luYWxzLzY5LzFm/LzY0LzY5MWY2NDdl/ZDU4MTVkNDFkMWIy/N2U5YTlhY2M2MGI0/LmpwZw",
        "alt" => "Object Oriented Programming diagram",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "Concepts and Technologies of AI",
        "description" => "Learn Concepts and Technologies of AI with the best Professors.",
        "image" => "https://imgs.search.brave.com/iYM4-2ALLhvZ7Boe4NTfPY6VRMFpnOQZZg96E0tk17M/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly93d3cu/dHV0b3JpYWxzcG9p/bnQuY29tL2FydGlm/aWNpYWxfaW50ZWxs/aWdlbmNlL2ltYWdl/cy9jb21wb25lbnRz/X29mX2FpLmpwZw",
        "alt" => "Concepts and Technologies of AI diagram",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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
                <?php foreach ($featuredCourses as $course): ?>
                    <article>
                        <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" style="max-width: 35%; height: auto;">
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                        <span>Level: <?= htmlspecialchars($course["category"]["Level"]) ?> | Duration: <?= htmlspecialchars($course["category"]["Length"]) ?></span>
                    </article>
                <?php endforeach; ?>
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