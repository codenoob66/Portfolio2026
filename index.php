<?php include 'includes/header.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Hi, I'm Rafael <span class="highlight">A Front-End Developer</span></h1>
                <p>Converting creative designs into pixel-perfect, responsive reality.</p>
                <a href="#projects" class="btn">View My Work</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title">About Me</h2>
            <div class="about-grid">
                <div class="about-text">
                    <p>I specialize in building responsive websites that are fast, accessible, and user-friendly. With a strong foundation in HTML, CSS, and PHP, I bridge the gap between design and functionality.</p>
                    <ul class="skills-list">
                        <li>HTML5 / CSS3</li>
                        <li>PHP / WordPress</li>
                        <li>Mobile Responsive Design</li>
                        <li>Modern UI/UX Principles</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="projects">
        <div class="container">
            <h2 class="section-title">Featured Projects</h2>
            <div class="project-grid">
                <!-- Project 1 -->
                <article class="project-card">
                    <div class="project-img" style="background-color: #ddd; height: 200px;"></div>
                    <div class="project-info">
                        <h3>Design Conversion</h3>
                        <p>PSD to Responsive HTML/CSS conversion with semantic structure.</p>
                        <a href="#" class="project-link">Learn More</a>
                    </div>
                </article>
                <!-- Project 2 -->
                <article class="project-card">
                    <div class="project-img" style="background-color: #ccc; height: 200px;"></div>
                    <div class="project-info">
                        <h3>WordPress Customization</h3>
                        <p>Tailoring WordPress themes to meet specific client requirements.</p>
                        <a href="#" class="project-link">Learn More</a>
                    </div>
                </article>
                <!-- Project 3 -->
                <article class="project-card">
                    <div class="project-img" style="background-color: #bbb; height: 200px;"></div>
                    <div class="project-info">
                        <h3>Responsive Layouts</h3>
                        <p>Complex grid systems built from scratch without frameworks.</p>
                        <a href="#" class="project-link">Learn More</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-container">
                <p>I'm currently looking for new opportunities. Feel free to reach out!</p>
                <a href="mailto:rafael@codesbyrafael.com" class="btn">Send an Email</a>
                <form action="./functions/mail.php" method="post">
                    <label for="name">Your Name</label>
                    <input type="text" name="name">
                    <label for="Email">Email Address</label>
                    <input type="text" name="email" >
                    <textarea name="message" id="" placeholder="Write your message here"></textarea>
                    <button type="submit">Submit</button>
                </form>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
