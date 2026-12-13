<?php
// Load the reusable functions. require_once prevents duplicate function errors.
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/functions.php'; // Added again as required by the workshop exercise.

// Course data: each course uses the same set of details.
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to build modern websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Computer screen showing web development work",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.w3schools.com/html/"
    ],
    [
        "title" => "Data Science",
        "description" => "Learn data analysis, Python and data visualization.",
        "image" => "https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600",
        "alt" => "Data analytics charts on a computer screen",
        "category" => [
            "Name" => "Data Science",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ],
        "link" => "https://www.w3schools.com/python/"
    ],
    [
        "title" => "Computer Basics",
        "description" => "Understand essential computer skills and digital literacy.",
        "image" => "https://images.unsplash.com/photo-1516321497487-e288fb19713f?w=600",
        "alt" => "Student learning with a laptop",
        "category" => [
            "Name" => "Computer Basics",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.w3schools.com/"
    ],
    [
        "title" => "PHP Programming",
        "description" => "Understand PHP fundamentals, arrays, functions and server-side web development.",
        "image" => "https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600",
        "alt" => "Programming code displayed on a computer monitor",
        "category" => [
            "Name" => "Programming",
            "Level" => "Advanced",
            "Length" => "7 weeks"
        ],
        "link" => "https://www.php.net/manual/en/"
    ]
];

// Task 3: use the built-in array functions through reusable functions.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LearnHub student learning resource platform">
    <title>LearnHub | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header" id="home">
        <div class="header-content">
            <h1>LearnHub</h1>
            <p>Your Online Learning Resource Platform</p>
        </div>
    </header>

    <nav class="main-nav" aria-label="Main navigation">
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#contact">Contact</a>
    </nav>

    <div class="container">
        <main>
            <section class="welcome-section">
                <h2>Welcome to LearnHub</h2>
                <p>
                    LearnHub provides students with useful learning materials,
                    tutorials, courses and educational resources. Choose a course
                    and start learning something new today.
                </p>
                <figure class="welcome-image">
                    <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=1000"
                         alt="Books and study materials arranged on a table">
                    <figcaption>Learn something new every day!</figcaption>
                </figure>
            </section>

            <section id="courses">
                <div class="section-heading">
                    <h2>Our Featured Courses</h2>
                    <p>All course cards below are generated from one PHP array using foreach.</p>
                </div>

                <div class="course-container">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="card">
                            <img src="<?= e($course['image']) ?>" alt="<?= e($course['alt']) ?>">
                            <div class="card-content">
                                <span class="tag"><?= e($course['category']['Name']) ?></span>
                                <h3><?= e($course['title']) ?></h3>
                                <p><?= e($course['description']) ?></p>
                                <p class="course-detail">
                                    <strong>Level:</strong> <?= e($course['category']['Level']) ?>
                                </p>
                                <p class="course-detail">
                                    <strong>Length:</strong> <?= e($course['category']['Length']) ?>
                                </p>
                                <a class="learn-button" href="<?= e($course['link']) ?>" target="_blank" rel="noopener noreferrer">
                                    Learn More
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <p>These courses are displayed using <code>array_filter()</code>. Only Beginner courses appear here.</p>
                <div class="course-container">
                    <?php if (count($beginnerCourses) > 0): ?>
                        <?php foreach ($beginnerCourses as $course): ?>
                            <article class="card beginner-card">
                                <img src="<?= e($course['image']) ?>" alt="<?= e($course['alt']) ?>">
                                <div class="card-content">
                                    <span class="tag">Beginner</span>
                                    <h3><?= e($course['title']) ?></h3>
                                    <p><?= e($course['description']) ?></p>
                                    <p class="course-detail"><strong>Length:</strong> <?= e($course['category']['Length']) ?></p>
                                    <a class="learn-button" href="<?= e($course['link']) ?>" target="_blank" rel="noopener noreferrer">
                                        Learn More
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No beginner courses are available at the moment.</p>
                    <?php endif; ?>
                </div>
            </section>

            <section id="course-glance">
                <h2>Course at a Glance</h2>
                <p>Each line below is created using <code>array_map()</code>.</p>
                <ul class="summary-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= e($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total-time">
                    <strong>Total study time:</strong> <?= e(formatDuration($totalWeeks)) ?>
                </p>
                <p class="function-note">
                    The total is calculated using <code>array_reduce()</code>.
                </p>
            </section>

            <section id="resources">
                <h2>Study Resources</h2>
                <ul class="resource-list">
                    <li><a href="https://www.w3schools.com/html/" target="_blank" rel="noopener noreferrer">HTML and CSS Notes</a></li>
                    <li><a href="https://www.php.net/manual/en/" target="_blank" rel="noopener noreferrer">PHP Programming Documentation</a></li>
                    <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">Web Development Guides</a></li>
                    <li><a href="https://www.freecodecamp.org/" target="_blank" rel="noopener noreferrer">Practice Exercises</a></li>
                </ul>
            </section>

            <section id="media">
                <h2>Learning Multimedia</h2>
                <p>Use these free learning resources to watch tutorials and practise.</p>
                <div class="media-links">
                    <a href="https://www.youtube.com/results?search_query=web+development+for+beginners"
                       target="_blank" rel="noopener noreferrer">Watch Web Development Tutorials</a>
                    <a href="https://www.bbc.co.uk/learningenglish"
                       target="_blank" rel="noopener noreferrer">Listen to English Learning Audio</a>
                </div>
            </section>
        </main>

        <aside class="sidebar">
            <h2>Announcements</h2>
            <p>New HTML course is available!</p>
            <hr>
            <p>Assignment submission: Friday</p>
            <hr>
            <h3>Useful Links</h3>
            <ul>
                <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">W3Schools</a></li>
                <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">MDN Docs</a></li>
                <li><a href="https://www.freecodecamp.org/" target="_blank" rel="noopener noreferrer">FreeCodeCamp</a></li>
            </ul>
        </aside>
    </div>

    <footer id="contact">
        <h3>LearnHub</h3>
        <p>Student Learning Resource Platform</p>
        <p>&copy; <?= date('Y') ?> LearnHub. All Rights Reserved.</p>
    </footer>
</body>
</html>
