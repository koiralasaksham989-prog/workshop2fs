<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <h1>Paathsala</h1>
        <p>Student Learning Resource Platform</p>

        <!-- Navigation -->
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#materials">Study Materials</a></li>
                <li><a href="#video">Video</a></li>
                <li><a href="#audio">Audio</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <h2>Welcome to StudyHub</h2>

        <p>
            Learn new skills, explore educational resources,
            and improve your knowledge every day.
        </p>

        <img
            src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6"
            alt="Books and educational study materials">
    </section>

    <!-- Main Layout -->
    <div class="container">

        <main>

            <!-- Learning Resources -->
            <section id="resources">
                <h2>Learning Resources</h2>

                <div class="resource-grid">

                    <article class="card">
                        <img
                            src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3"
                            alt="Computer used for web development">

                        <h3>Web Development</h3>

                        <p>
                            Learn HTML, CSS, and website design.
                        </p>

                        <a href="https://www.w3schools.com/html/">
                            Learn HTML
                        </a>
                    </article>

                    <article class="card">
                        <img
                            src="https://images.unsplash.com/photo-1509228468518-180dd4864904"
                            alt="Mathematics study and calculations">

                        <h3>Mathematics</h3>

                        <p>
                            Practice mathematics and solve problems.
                        </p>

                        <a href="https://www.khanacademy.org/math">
                            Learn Mathematics
                        </a>
                    </article>

                    <article class="card">
                        <img
                            src="https://images.unsplash.com/photo-1532094349884-543bc11b234d"
                            alt="Science laboratory equipment">

                        <h3>Science</h3>

                        <p>
                            Explore science and technology topics.
                        </p>

                        <a href="https://www.khanacademy.org/science">
                            Learn Science
                        </a>
                    </article>

                </div>
            </section>

            <!-- Study Materials -->
            <section id="materials">
                <h2>Study Materials</h2>

                <article class="card">
                    <h3>HTML Notes</h3>

                    <p>
                        HTML is used to create the structure
                        of webpages.
                    </p>

                    <ul>
                        <li>HTML Introduction</li>
                        <li>HTML Elements</li>
                        <li>HTML Forms</li>
                        <li>HTML Tables</li>
                    </ul>

                    <a href="https://www.w3schools.com/html/">
                        Read HTML Notes
                    </a>
                </article>
            </section>

            <!-- Figure and Figcaption -->
            <section>
                <h2>Study Inspiration</h2>

                <figure>
                    <img
                        src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173"
                        alt="Student studying and writing notes">

                    <figcaption>
                        Regular study and practice help students
                        achieve their academic goals.
                    </figcaption>
                </figure>
            </section>

            <!-- Video -->
            <section id="video">
                <h2>Educational Video</h2>

                <article class="card">
                    <h3>Learn HTML – Full Tutorial for Beginners</h3>

                    <iframe
                        width="100%"
                        height="315"
                        src="https://www.youtube.com/embed/kUMe1FH4CHE"
                        title="Learn HTML – Full Tutorial for Beginners"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>

                    <p>
                        A complete beginner course on HTML5 by freeCodeCamp.
                        Watch it to learn how webpages are structured.
                    </p>
                </article>
            </section>

            <!-- Audio -->
            <section id="audio">
                <h2>Audio Learning</h2>

                <article class="card">
                    <h3>HTML Basics – Audio Lesson</h3>

                    <audio controls>
                        <source
                            src="C:\Users\itdep\OneDrive\Documents\y2 workshop1 full\audio\html-lesson (1).mp3"
                            type="audio/mpeg">

                        Your browser does not support audio.
                    </audio>

                    <p>
                        Listen to a quick 30-second revision of HTML basics. This audio
                        goes with the video above, so you can review the lesson
                        while you study or travel.
                    </p>
                </article>
            </section>

        </main>

        <!-- Sidebar -->
        <aside>
            <h2>Study Tips</h2>

            <ul>
                <li>Make a daily timetable.</li>
                <li>Study regularly.</li>
                <li>Take short breaks.</li>
                <li>Practice your lessons.</li>
                <li>Revise your notes.</li>
            </ul>

            <hr>

            <h2>Announcements</h2>

            <p>
                New study materials are available.
                Keep learning and stay motivated!
            </p>

            <h2>Useful Website</h2>

            <p>
                <a href="https://www.khanacademy.org/">
                    Khan Academy
                </a>
            </p>
        </aside>

    </div>

    <!-- Footer -->
    <footer id="about">
        <h2>About StudyHub</h2>

        <p>
            StudyHub provides students with educational
            resources and useful study materials.
        </p>

        <p>© 2026 StudyHub | Student Learning Platform</p>
    </footer>

</body>
</html>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Learning Resource Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <main>

        <!-- All Learning Resources -->
        <section id="resources">

            <h2>Learning Resources</h2>

            <div class="resource-grid">

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="card">

                        <img
                            src="<?php echo htmlspecialchars($course['image']); ?>"
                            alt="<?php echo htmlspecialchars($course['alt']); ?>"
                        >

                        <h3>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($course['description']); ?>
                        </p>

                        <p>
                            Category:
                            <?php echo htmlspecialchars($course['category']['Name']); ?>
                        </p>

                        <p>
                            Level:
                            <?php echo htmlspecialchars($course['category']['Level']); ?>
                        </p>

                        <p>
                            Duration:
                            <?php echo formatDuration((int) $course['category']['Length']); ?>
                        </p>

                        <a href="<?php echo htmlspecialchars($course['link']); ?>">
                            Learn More
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Beginner Courses -->
        <section id="beginner-courses">

            <h2>Beginner Courses</h2>

            <div class="resource-grid">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="card">

                        <img
                            src="<?php echo htmlspecialchars($course['image']); ?>"
                            alt="<?php echo htmlspecialchars($course['alt']); ?>"
                        >

                        <h3>
                            <?php echo htmlspecialchars($course['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($course['description']); ?>
                        </p>

                        <p>
                            Category:
                            <?php echo htmlspecialchars($course['category']['Name']); ?>
                        </p>

                        <p>
                            Duration:
                            <?php echo formatDuration((int) $course['category']['Length']); ?>
                        </p>

                        <a href="<?php echo htmlspecialchars($course['link']); ?>">
                            Learn More
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Course at a Glance -->
        <section id="course-summary">

            <h2>Course at a Glance</h2>

            <ul>

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?php echo htmlspecialchars($summary); ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </section>


        <!-- Total Study Time -->
        <section id="total-study-time">

            <h2>Total Study Time</h2>

            <p>
                Total study time:
                <?php echo $totalWeeks; ?>
                weeks
            </p>

        </section>

    </main>

</div>

</body>
</html>
