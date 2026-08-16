<?php

/* =========================================================
   DATABASE CONNECTION
========================================================= */

require_once "config.php";


/* =========================================================
   CONTACT FORM
========================================================= */

$success = "";
$error = "";

$name = "";
$email = "";
$subject = "";
$message = "";


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["send_message"])) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");


    /* VALIDATION */

    if ($name === "" || $email === "" || $message === "") {

        $error = "Please complete all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($name) > 100) {

        $error = "Name is too long.";

    } elseif (strlen($email) > 150) {

        $error = "Email address is too long.";

    } elseif (strlen($subject) > 200) {

        $error = "Subject is too long.";

    } elseif (strlen($message) > 5000) {

        $error = "Message is too long.";

    } else {

        /* INSERT MESSAGE */

        $sql = "
            INSERT INTO messages
            (name, email, subject, message)
            VALUES (?, ?, ?, ?)
        ";

        $stmt = mysqli_prepare($conn, $sql);


        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $name,
                $email,
                $subject,
                $message
            );


            if (mysqli_stmt_execute($stmt)) {

                $success = "Your message has been sent successfully.";

                /* CLEAR FORM */

                $name = "";
                $email = "";
                $subject = "";
                $message = "";

            } else {

                $error = "Unable to save your message.";

            }


            mysqli_stmt_close($stmt);

        } else {

            $error = "Database error.";

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<meta
    name="description"
    content="John Marvin Alvarez - Full Stack Web Developer Portfolio"
>

<title>
John Marvin Alvarez | Full Stack Web Developer
</title>

<!-- =====================================================
     SEPARATE CSS
===================================================== -->

<link rel="stylesheet" href="style.css">

</head>


<body>


<!-- =====================================================
     BACKGROUND
===================================================== -->

<div class="grid-background"></div>

<div
    class="background-glow"
    id="backgroundGlow"
></div>


<!-- =====================================================
     HEADER
===================================================== -->

<header
    class="header"
    id="header"
>

    <a
        href="#home"
        class="logo"
    >
        John Marvin
        <span>Alvarez</span>
    </a>


    <button
        class="menu-btn"
        id="menuBtn"
        type="button"
        aria-label="Open navigation"
    >

        <span></span>
        <span></span>
        <span></span>

    </button>


    <nav
        class="nav"
        id="nav"
    >

        <a
            href="#home"
            class="active"
        >
            Home
        </a>

        <a href="#about">
            About
        </a>

        <a href="#education">
            Education
        </a>

        <a href="#services">
            Services
        </a>

        <a href="#skills">
            Skills
        </a>

        <a href="#projects">
            Projects
        </a>

        <a href="#contact">
            Contact
        </a>

    </nav>

</header>


<!-- =====================================================
     HOME
===================================================== -->

<section
    class="hero section"
    id="home"
>

    <div class="hero-content reveal">

        <p class="eyebrow">
            WELCOME TO MY PORTFOLIO
        </p>


        <h1>

            Hi, I'm 

            <span>
                John Marvin Alvarez
            </span>

        </h1>


        <h2>

            I'm a

            <span
                id="typing"
                class="typing"
            ></span>

            <span class="caret">|</span>

        </h2>


        <p class="hero-text">

            I am a passionate Full Stack Web Developer
            who creates modern, responsive and
            user-friendly websites and web applications
            using HTML, CSS, JavaScript, PHP and MySQL.

        </p>


        <!-- SOCIAL LINKS -->

        <div class="socials">

            <a
                href="#"
                aria-label="Facebook"
            >
                f
            </a>

            <a
                href="#"
                aria-label="Instagram"
            >
                ◎
            </a>

            <a
                href="#"
                aria-label="GitHub"
            >
                ◉
            </a>

            <a
                href="#contact"
                aria-label="Contact"
            >
                @
            </a>

        </div>


        <!-- BUTTONS -->

        <div class="hero-buttons">

            <a
                href="#projects"
                class="btn btn-primary"
            >

                View Projects

                <span>↗</span>

            </a>


            <a
                href="#contact"
                class="btn btn-outline"
            >

                Contact Me

            </a>

        </div>

    </div>


    <!-- =================================================
         PROFILE
    ================================================= -->

    <div class="hero-photo reveal">

        <div
            class="photo-ring ring-one"
        ></div>

        <div
            class="photo-ring ring-two"
        ></div>


        <div class="photo-circle">

            <div class="placeholder-content">

                <strong>
                    JOHN MARVIN ALVAREZ
                </strong>

                <small>
                    Full Stack Web Developer
                </small>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     ABOUT
===================================================== -->

<section
    class="section content-section"
    id="about"
>

    <div class="section-heading reveal">

        <span>
            01
        </span>

        <h2>
            About Me
        </h2>

        <p>
            Get to know me.
        </p>

    </div>


    <div class="about-grid">


        <article class="glass-card reveal">

            <div class="about-icon">
                &lt;/&gt;
            </div>

            <h3>
                Full Stack Developer
            </h3>

            <p>

                I'm John Marvin Alvarez, a developer
                passionate about building functional,
                responsive and visually appealing
                websites and web applications.

            </p>

        </article>


        <article class="glass-card reveal">

            <div class="about-icon">
                💡
            </div>

            <h3>
                Problem Solver
            </h3>

            <p>

                I enjoy solving programming problems,
                creating database systems and turning
                ideas into working applications.

            </p>

        </article>


        <article class="glass-card reveal">

            <div class="about-icon">
                🚀
            </div>

            <h3>
                Always Learning
            </h3>

            <p>

                I continuously improve my programming,
                database, web development and UI/UX
                design skills.

            </p>

        </article>


    </div>

</section>


<!-- =====================================================
     EDUCATION
===================================================== -->

<section
    class="section content-section"
    id="education"
>

    <div class="section-heading reveal">

        <span>
            02
        </span>

        <h2>
            Education
        </h2>

        <p>
            My academic journey.
        </p>

    </div>


    <div class="timeline">


        <article class="glass-card reveal">

            <div class="card-icon">
                🎓
            </div>

            <div>

                <span class="date">
                    COLLEGE
                </span>

                <h3>
                    Bachelor of Science in Information Systems
                </h3>

                <p>
                    Information Systems
                </p>

                <small>
                    Programming, database management,
                    systems analysis and web development.
                </small>

            </div>

        </article>


        <article class="glass-card reveal">

            <div class="card-icon">
                💻
            </div>

            <div>

                <span class="date">
                    DEVELOPMENT
                </span>

                <h3>
                    Full Stack Web Development
                </h3>

                <p>
                    HTML, CSS, JavaScript, PHP and MySQL
                </p>

                <small>
                    Front-end and back-end web development.
                </small>

            </div>

        </article>


    </div>

</section>


<!-- =====================================================
     SERVICES
===================================================== -->

<section
    class="section content-section"
    id="services"
>

    <div class="section-heading reveal">

        <span>
            03
        </span>

        <h2>
            Services
        </h2>

        <p>
            What I can build.
        </p>

    </div>


    <div class="cards-grid">


        <article class="service-card reveal">

            <div class="service-number">
                01
            </div>

            <h3>
                Web Development
            </h3>

            <p>

                Responsive websites and web applications
                using HTML, CSS, JavaScript, PHP and MySQL.

            </p>

            <span class="service-arrow">
                ↗
            </span>

        </article>


        <article class="service-card reveal">

            <div class="service-number">
                02
            </div>

            <h3>
                Backend Development
            </h3>

            <p>

                PHP and MySQL systems with authentication,
                CRUD operations, dashboards and database
                management.

            </p>

            <span class="service-arrow">
                ↗
            </span>

        </article>


        <article class="service-card reveal">

            <div class="service-number">
                03
            </div>

            <h3>
                UI / UX Design
            </h3>

            <p>

                Modern responsive interfaces with clean
                layouts, animations and interactive effects.

            </p>

            <span class="service-arrow">
                ↗
            </span>

        </article>


    </div>

</section>


<!-- =====================================================
     SKILLS
===================================================== -->

<section
    class="section content-section"
    id="skills"
>

    <div class="section-heading reveal">

        <span>
            04
        </span>

        <h2>
            Skills
        </h2>

        <p>
            Technologies I use.
        </p>

    </div>


    <div class="skills-layout">


        <div class="skill-panel glass-card reveal">


            <div class="skill">

                <div>

                    <span>
                        HTML / CSS
                    </span>

                    <b>
                        95%
                    </b>

                </div>

                <div class="bar">

                    <i
                        style="--value:95%"
                    ></i>

                </div>

            </div>


            <div class="skill">

                <div>

                    <span>
                        JavaScript
                    </span>

                    <b>
                        85%
                    </b>

                </div>

                <div class="bar">

                    <i
                        style="--value:85%"
                    ></i>

                </div>

            </div>


            <div class="skill">

                <div>

                    <span>
                        PHP
                    </span>

                    <b>
                        90%
                    </b>

                </div>

                <div class="bar">

                    <i
                        style="--value:90%"
                    ></i>

                </div>

            </div>


            <div class="skill">

                <div>

                    <span>
                        MySQL
                    </span>

                    <b>
                        88%
                    </b>

                </div>

                <div class="bar">

                    <i
                        style="--value:88%"
                    ></i>

                </div>

            </div>


        </div>


        <div class="tech-cloud reveal">

            <span>HTML5</span>

            <span>CSS3</span>

            <span>JavaScript</span>

            <span>PHP</span>

            <span>MySQL</span>

            <span>XAMPP</span>

            <span>Git</span>

            <span>Responsive Design</span>

            <span>UI/UX</span>

        </div>


    </div>

</section>


<!-- =====================================================
     PROJECTS
===================================================== -->

<section
    class="section content-section"
    id="projects"
>

    <div class="section-heading reveal">

        <span>
            05
        </span>

        <h2>
            Projects
        </h2>

        <p>
            Some of my projects.
        </p>

    </div>


    <div class="projects-grid">


        <article class="project-card reveal">

            <div class="project-image">

                <span>
                    PHP + MYSQL
                </span>

            </div>


            <div class="project-content">

                <small>
                    WEB APPLICATION
                </small>

                <h3>
                    Water Refilling Management System
                </h3>

                <p>

                    A database-driven management system
                    with users, products, orders and
                    administrative functions.

                </p>


                <div class="project-tags">

                    <span>PHP</span>

                    <span>MySQL</span>

                    <span>JavaScript</span>

                </div>

            </div>

        </article>


        <article class="project-card reveal">

            <div class="project-image project-two">

                <span>
                    E-COMMERCE
                </span>

            </div>


            <div class="project-content">

                <small>
                    WEB SYSTEM
                </small>

                <h3>
                    Agricultural Supply Shop
                </h3>

                <p>

                    An agricultural products e-commerce
                    system with product management,
                    stock and orders.

                </p>


                <div class="project-tags">

                    <span>PHP</span>

                    <span>MySQL</span>

                    <span>CSS</span>

                </div>

            </div>

        </article>


        <article class="project-card reveal">

            <div class="project-image project-three">

                <span>
                    IOT
                </span>

            </div>


            <div class="project-content">

                <small>
                    IOT PROJECT
                </small>

                <h3>
                    Smart IoT System
                </h3>

                <p>

                    IoT-based projects using ESP8266,
                    Arduino and connected web interfaces.

                </p>


                <div class="project-tags">

                    <span>ESP8266</span>

                    <span>Arduino</span>

                    <span>PHP</span>

                </div>

            </div>

        </article>


    </div>

</section>


<!-- =====================================================
     CONTACT
===================================================== -->

<section
    class="section content-section"
    id="contact"
>

    <div class="section-heading reveal">

        <span>
            06
        </span>

        <h2>
            Contact
        </h2>

        <p>
            Let's build something together.
        </p>

    </div>


    <div class="contact-grid">


        <!-- CONTACT INFORMATION -->

        <div class="contact-info glass-card reveal">

            <h3>
                Let's work together.
            </h3>

            <p>

                If you have a website, system or
                application idea, send me a message.

            </p>


            <div class="contact-item">

                <span>
                    ✉
                </span>

                <div>

                    <small>
                        Email
                    </small>

                    <b>
                     alvarezjhonmarvin@gmail.com.com
                    </b>

                </div>

            </div>


            <div class="contact-item">

                <span>
                    ⌖
                </span>

                <div>

                    <small>
                        Location
                    </small>

                    <b>
                        Philippines
                    </b>

                </div>

            </div>


        </div>


        <!-- CONTACT FORM -->

        <form
            class="contact-form glass-card reveal"
            method="POST"
            action="index.php#contact"
        >


            <?php if ($success !== ""): ?>

                <div class="alert success">

                    <?= htmlspecialchars($success) ?>

                </div>

            <?php endif; ?>


            <?php if ($error !== ""): ?>

                <div class="alert error">

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>


            <div class="input-row">


                <label>

                    Name *

                    <input
                        type="text"
                        name="name"
                        value="<?= htmlspecialchars($name) ?>"
                        placeholder="Your name"
                        maxlength="100"
                        required
                    >

                </label>


                <label>

                    Email *

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($email) ?>"
                        placeholder="you@example.com"
                        maxlength="150"
                        required
                    >

                </label>


            </div>


            <label>

                Subject

                <input
                    type="text"
                    name="subject"
                    value="<?= htmlspecialchars($subject) ?>"
                    placeholder="Project inquiry"
                    maxlength="200"
                >

            </label>


            <label>

                Message *

                <textarea
                    name="message"
                    rows="6"
                    placeholder="Tell me about your project..."
                    maxlength="5000"
                    required
                ><?= htmlspecialchars($message) ?></textarea>

            </label>


            <button
                type="submit"
                name="send_message"
                class="btn btn-primary submit-btn"
            >

                Send Message

                <span>
                    →
                </span>

            </button>


        </form>


    </div>

</section>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer>

    <p>

        © <?= date("Y") ?>

        John Marvin Alvarez.

        All Rights Reserved.

    </p>


    <a href="#home">

        Back to top ↑

    </a>

</footer>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

/* =========================================================
   MOBILE MENU
========================================================= */

const menuBtn =
    document.getElementById("menuBtn");

const nav =
    document.getElementById("nav");


menuBtn.addEventListener(
    "click",
    function () {

        nav.classList.toggle("open");

    }
);


/* CLOSE MOBILE MENU */

document
    .querySelectorAll(".nav a")
    .forEach(function(link) {

        link.addEventListener(
            "click",
            function() {

                nav.classList.remove("open");

            }
        );

    });


/* =========================================================
   TYPING EFFECT
========================================================= */

const typing =
    document.getElementById("typing");


const words = [

    "Web Developer",

    "PHP Developer",

    "Full Stack Developer",

    "Programmer",

    "UI/UX Designer"

];


let wordIndex = 0;

let charIndex = 0;

let deleting = false;


function typeEffect() {

    const currentWord =
        words[wordIndex];


    if (!deleting) {

        typing.textContent =
            currentWord.substring(
                0,
                charIndex + 1
            );

        charIndex++;


        if (
            charIndex ===
            currentWord.length
        ) {

            deleting = true;

            setTimeout(
                typeEffect,
                1400
            );

            return;

        }

    } else {

        typing.textContent =
            currentWord.substring(
                0,
                charIndex - 1
            );

        charIndex--;


        if (charIndex === 0) {

            deleting = false;

            wordIndex++;

            if (
                wordIndex >=
                words.length
            ) {

                wordIndex = 0;

            }

        }

    }


    setTimeout(
        typeEffect,
        deleting ? 55 : 90
    );

}


typeEffect();


/* =========================================================
   SCROLL REVEAL
========================================================= */

const revealElements =
    document.querySelectorAll(".reveal");


const observer =
    new IntersectionObserver(
        function(entries) {

            entries.forEach(
                function(entry) {

                    if (
                        entry.isIntersecting
                    ) {

                        entry.target
                            .classList
                            .add("visible");

                    }

                }
            );

        },
        {
            threshold: 0.12
        }
    );


revealElements.forEach(
    function(element) {

        observer.observe(element);

    }
);


/* =========================================================
   ACTIVE NAVIGATION
========================================================= */

const sections =
    document.querySelectorAll(
        "section[id]"
    );


const navLinks =
    document.querySelectorAll(
        ".nav a"
    );


window.addEventListener(
    "scroll",
    function() {

        let current = "";


        sections.forEach(
            function(section) {

                const sectionTop =
                    section.offsetTop - 180;


                if (
                    window.scrollY >=
                    sectionTop
                ) {

                    current =
                        section.getAttribute(
                            "id"
                        );

                }

            }
        );


        navLinks.forEach(
            function(link) {

                link.classList.remove(
                    "active"
                );


                if (
                    link.getAttribute(
                        "href"
                    ) === "#" + current
                ) {

                    link.classList.add(
                        "active"
                    );

                }

            }
        );

    }
);


/* =========================================================
   HEADER EFFECT
========================================================= */

const header =
    document.getElementById("header");


window.addEventListener(
    "scroll",
    function() {

        if (
            window.scrollY > 50
        ) {

            header.classList.add(
                "scrolled"
            );

        } else {

            header.classList.remove(
                "scrolled"
            );

        }

    }
);


/* =========================================================
   MOUSE GLOW
========================================================= */

const backgroundGlow =
    document.getElementById(
        "backgroundGlow"
    );


document.addEventListener(
    "mousemove",
    function(event) {

        backgroundGlow.style.left =
            (event.clientX - 250) + "px";

        backgroundGlow.style.top =
            (event.clientY - 250) + "px";

    }
);

</script>


</body>

</html>