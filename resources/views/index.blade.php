<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/resume.css') }}">
</head>
<body class="Resume">
    <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
    <nav class="side-nav" aria-label="Primary">
        <a href="#top">Home</a>
        <a href="#about">About</a>
        <a href="#resume">Resume</a>
        <a href="#portfolio">Portfolio</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
    </nav>

    <header class="hero" id="top">
        <img class="hero-photo" src="{{ template_asset('img/content/ero-bgjpg.jpg') }}" alt="Portrait in a red beanie">
        <div class="hero-wash"></div>
        <div class="hero-copy">
            <h1>Brandon Johnson</h1>
            <p class="role">I'm <b>Developer</b><span class="typed-cursor" aria-hidden="true">|</span></p>
            <div class="social">
                <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1z"/></svg></a>
                <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7.4c-.6.3-1.2.4-1.9.5a3.3 3.3 0 0 0 1.4-1.8 6.6 6.6 0 0 1-2.1.8 3.3 3.3 0 0 0-5.6 3 9.3 9.3 0 0 1-6.8-3.4 3.3 3.3 0 0 0 1 4.4 3.3 3.3 0 0 1-1.5-.4v.1a3.3 3.3 0 0 0 2.6 3.2 3.3 3.3 0 0 1-1.5.1 3.3 3.3 0 0 0 3.1 2.3A6.6 6.6 0 0 1 4 17.5 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4A6.5 6.5 0 0 0 20 7.4z"/></svg></a>
                <a href="https://linkedin.com/in/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 9H3.7v11h2.8V9zM5.1 3.3A1.7 1.7 0 1 0 5.1 6.7 1.7 1.7 0 0 0 5.1 3.3zM20.3 13.4c0-3.2-1.7-4.7-4-4.7-1.8 0-2.6 1-3.1 1.7V9H10.4c0 1.8 0 11 0 11h2.8v-6.1c0-.3 0-.7.1-1 .3-.7.9-1.4 2-1.4 1.4 0 2 1.1 2 2.6V20h2.8v-6.6h.2z"/></svg></a>
            </div>
        </div>
    </header>

    <main>
        <section class="section" id="about">
            <div class="wrap">
                <h2>ABOUT</h2>
                <p class="lead">I'm a designer and developer who loves turning complex problems into simple, beautiful interfaces. I work with startups and established brands to ship products people enjoy using.</p>
                <div class="about">
                    <img class="portrait" src="{{ template_asset('img/content/ero-bgjpg.jpg') }}" alt="Brandon Johnson in a red beanie">
                    <div>
                        <h3>UI/UX Designer &amp; Web Developer.</h3>
                        <p>Over the past decade I've designed and built websites, apps and brand systems for clients across a range of industries.</p>
                        <div class="facts-list">
                            <p><span>Birthday:</span> 1 May 1995</p>
                            <p><span>Age:</span> 30</p>
                            <p><span>Website:</span> www.example.com</p>
                            <p><span>Degree:</span> Master</p>
                            <p><span>Phone:</span> +123 456 7890</p>
                            <p><span>Email:</span> email@example.com</p>
                            <p><span>City:</span> New York, USA</p>
                            <p><span>Freelance:</span> Available</p>
                        </div>
                        <p>I care about the details, from typography and spacing to performance and accessibility, and I believe good design should be invisible and effortless to use.</p>
                        <p>When I'm not at my desk you'll find me sketching ideas, exploring new tools, or sharing what I learn with the wider design community.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="facts">
            <div class="wrap">
                <h2>FACTS</h2>
                <p class="lead">A few numbers from a decade of design and development work.</p>
                <div class="counts">
                    <p><strong>232</strong><span>Happy Clients</span></p>
                    <p><strong>521</strong><span>Projects</span></p>
                    <p><strong>1463</strong><span>Hours Of Support</span></p>
                    <p><strong>25</strong><span>Awards</span></p>
                </div>
            </div>
        </section>

        <section class="section" id="skills">
            <div class="wrap">
                <h2>SKILLS</h2>
                <div class="skills">
                    <article><h3>UI &amp; UX Design</h3><p>Wireframes, prototypes and polished interfaces that put the user first.</p></article>
                    <article><h3>Front-End Development</h3><p>Clean, accessible HTML, CSS and JavaScript that works on every screen.</p></article>
                    <article><h3>Brand Identity</h3><p>Logos, type systems and visual guidelines that give a brand a clear voice.</p></article>
                    <article><h3>Prototyping</h3><p>Interactive mock-ups that let you test and refine ideas before building.</p></article>
                    <article><h3>Design Systems</h3><p>Reusable components and patterns that keep products consistent as they grow.</p></article>
                </div>
            </div>
        </section>

        <section class="section" id="resume">
            <div class="wrap">
                <h2>RESUME</h2>
                <p class="lead">A snapshot of my education and the roles that have shaped my career.</p>
                <div class="resume-grid">
                    <div>
                        <h3>Summary</h3>
                        <article class="block">
                            <h4>Brandon Johnson</h4>
                            <p>Innovative and deadline-driven Graphic Designer with 3+ years of experience designing and developing user-centered digital/print marketing material from initial concept to final, polished deliverable.</p>
                            <ul>
                                <li>127 Portland Ave, Orlando, FL</li>
                                <li>(123) 456-7891</li>
                                <li>brandon.johnson@example.com</li>
                            </ul>
                        </article>
                        <h3>Education</h3>
                        <article class="block">
                            <h4>Master of Fine Arts &amp; Graphic Design</h4>
                            <p class="when">2015 - 2016</p>
                            <p>Rochester Institute of Technology, Rochester, NY</p>
                            <p>Focused on interaction design and visual communication, graduating with distinction and a portfolio of student-led projects.</p>
                        </article>
                        <article class="block">
                            <h4>Bachelor of Fine Arts &amp; Graphic Design</h4>
                            <p class="when">2010 - 2014</p>
                            <p>Rochester Institute of Technology, Rochester, NY</p>
                            <p>Studied the fundamentals of graphic design, typography and colour, building the foundation for a career in digital product work.</p>
                        </article>
                    </div>
                    <div>
                        <h3>Professional Experience</h3>
                        <article class="block">
                            <h4>Senior graphic design specialist</h4>
                            <p class="when">2019 - Present</p>
                            <p>Experion, New York, NY</p>
                            <ul>
                                <li>Lead in the design, development, and implementation of the graphic, layout, and production communication materials</li>
                                <li>Delegate tasks to the 7 members of the design team and provide counsel on all aspects of the project.</li>
                                <li>Supervise the assessment of all graphic materials in order to ensure quality and accuracy of the design</li>
                                <li>Oversee the efficient use of production project budgets ranging from $2,000 - $25,000</li>
                            </ul>
                        </article>
                        <article class="block">
                            <h4>Graphic design specialist</h4>
                            <p class="when">2017 - 2018</p>
                            <p>Stepping Stone Advertising, New York, NY</p>
                            <ul>
                                <li>Developed numerous marketing programs (logos, brochures,infographics, presentations, and advertisements).</li>
                                <li>Managed up to 5 projects or tasks at a given time while under pressure</li>
                                <li>Recommended and consulted with clients on the most appropriate graphic design</li>
                                <li>Created 4+ design presentations and proposals a month for clients and account managers</li>
                            </ul>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="portfolio">
            <div class="wrap">
                <h2>PORTFOLIO</h2>
                <p class="lead">A selection of recent projects across apps, print and the web.</p>
                <div class="filters" role="tablist">
                    <button type="button" class="active" data-filter="all">ALL</button>
                    <button type="button" data-filter="app">APP</button>
                    <button type="button" data-filter="card">CARD</button>
                    <button type="button" data-filter="web">WEB</button>
                </div>
                <div class="grid">
                    <figure data-cat="app"><img src="{{ template_asset('img/content/ortfolio-1jpg.jpg') }}" alt="Portfolio 1"></figure>
                    <figure data-cat="all"><img src="{{ template_asset('img/content/ortfolio-2jpg.jpg') }}" alt="Portfolio 2"></figure>
                    <figure data-cat="app"><img src="{{ template_asset('img/content/ortfolio-3jpg.jpg') }}" alt="Portfolio 3"></figure>
                    <figure data-cat="card"><img src="{{ template_asset('img/content/ortfolio-4jpg.jpg') }}" alt="Portfolio 4"></figure>
                    <figure data-cat="web"><img src="{{ template_asset('img/content/ortfolio-5jpg.jpg') }}" alt="Portfolio 5"></figure>
                    <figure data-cat="app"><img src="{{ template_asset('img/content/ortfolio-6jpg.jpg') }}" alt="Portfolio 6"></figure>
                    <figure data-cat="card"><img src="{{ template_asset('img/content/ortfolio-7jpg.jpg') }}" alt="Portfolio 7"></figure>
                    <figure data-cat="card"><img src="{{ template_asset('img/content/ortfolio-8jpg.jpg') }}" alt="Portfolio 8"></figure>
                    <figure data-cat="web"><img src="{{ template_asset('img/content/ortfolio-9jpg.jpg') }}" alt="Portfolio 9"></figure>
                    <figure data-cat="all"><img src="{{ template_asset('img/content/ortfolio-details-1jpg.jpg') }}" alt="Portfolio detail 1"></figure>
                    <figure data-cat="all"><img src="{{ template_asset('img/content/ortfolio-details-2jpg.jpg') }}" alt="Portfolio detail 2"></figure>
                    <figure data-cat="web"><img src="{{ template_asset('img/content/ortfolio-details-3jpg.jpg') }}" alt="Portfolio detail 3"></figure>
                </div>
            </div>
        </section>

        <section class="section" id="services">
            <div class="wrap">
                <h2>SERVICES</h2>
                <p class="lead">How I can help bring your next project to life.</p>
                <div class="services">
                    <article><h3>Web Design</h3><p>Responsive, modern websites designed around your audience and your goals.</p></article>
                    <article><h3>App Design</h3><p>Intuitive mobile and web app experiences, from first sketch to final screen.</p></article>
                    <article><h3>Branding</h3><p>Distinctive identities that help your business stand out and stay memorable.</p></article>
                    <article><h3>Illustration</h3><p>Custom illustrations and icons that bring personality to your product.</p></article>
                    <article><h3>Consulting</h3><p>Design reviews and advice to help your team ship better, faster.</p></article>
                    <article><h3>Development</h3><p>Hand-coded front-ends that turn designs into fast, accessible pages.</p></article>
                </div>
            </div>
        </section>

        <section class="section" id="testimonials">
            <div class="wrap">
                <h2>TESTIMONIALS</h2>
                <div class="quotes">
                    <article>
                        <p>Brandon redesigned our product from the ground up. Sign-ups climbed and our users finally find what they need.</p>
                        <h3>Wilma Hover</h3>
                        <p class="role-name">Nimbus App · Founder</p>
                    </article>
                    <article>
                        <p>A rare designer who also writes solid code. The handoff was seamless and the result shipped ahead of schedule.</p>
                        <h3>Daniel Reyes</h3>
                        <p class="role-name">Craftline · CTO</p>
                    </article>
                    <article>
                        <p>Our new brand feels like us. Brandon listened carefully and turned a vague brief into something we're proud of.</p>
                        <h3>Hattie Nelson</h3>
                        <p class="role-name">Fernwood Studio · Director</p>
                    </article>
                    <article>
                        <p>Clear communication, thoughtful design and no drama. I'd hire him again for any project without hesitation.</p>
                        <h3>John Doe</h3>
                        <p class="role-name">Bright Market · Product Lead</p>
                    </article>
                    <article>
                        <p>The site is fast, accessible and beautiful. Our customers notice the difference and so does our team.</p>
                        <h3>Mark Brown</h3>
                        <p class="role-name">Oak &amp; Iron · Owner</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" id="contact">
            <div class="wrap">
                <h2>CONTACT</h2>
                <div class="contact-grid">
                    <div>
                        <p><strong>Location</strong></p>
                        <p>A108 Adam Street, New York, NY 535022</p>
                        <p>email@example.com</p>
                        <p>+123 456 7890</p>
                    </div>
                    <form action="#contact">
                        <input name="name" type="text" placeholder="Your Name" required>
                        <input name="email" type="email" placeholder="Your Email" required>
                        <input name="subject" type="text" placeholder="Subject">
                        <textarea name="message" placeholder="Message"></textarea>
                        <button class="send" type="submit">Send</button>
                        <p class="sent" id="sent">Your Email was sent successfully</p>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <strong>Brandon Johnson</strong>
        <div class="foot-links">
            <a href="#top">Home</a>
            <a href="#about">Blog</a>
            <a href="#portfolio">Shop</a>
            <a href="#contact">Contact us</a>
        </div>
        <p>© All Rights Reserved.</p>
    </footer>
    <script>
        document.querySelectorAll('.filters button').forEach(function (button) {
            button.addEventListener('click', function () {
                document.querySelectorAll('.filters button').forEach(function (item) { item.classList.remove('active'); });
                button.classList.add('active');
                var filter = button.getAttribute('data-filter');
                document.querySelectorAll('.grid figure').forEach(function (figure) {
                    var cat = figure.getAttribute('data-cat');
                    var show = filter === 'all' || cat === filter;
                    figure.classList.toggle('hidden', !show);
                });
            });
        });
        document.querySelector('#contact form').addEventListener('submit', function (event) {
            event.preventDefault();
            document.getElementById('sent').style.display = 'block';
        });
    </script>
</body>
</html>
