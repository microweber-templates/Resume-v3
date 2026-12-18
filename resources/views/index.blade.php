<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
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
                <p class="lead">Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
                <div class="about">
                    <img class="portrait" src="{{ template_asset('img/content/ero-bgjpg.jpg') }}" alt="Brandon Johnson in a red beanie">
                    <div>
                        <h3>UI/UX Designer &amp; Web Developer.</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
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
                        <p>Officiis eligendi itaque labore et dolorum mollitia officiis optio vero. Quisquam sunt adipisci omnis et ut. Nulla accusantium dolor incidunt officia tempore. Et eius omnis.</p>
                        <p>Cupiditate ut dicta maxime officiis quidem quia. Sed et consectetur qui quia repellendus itaque neque. Aliquid amet quidem ut quaerat cupiditate. Ab et eum qui repellendus omnis culpa magni laudantium dolores.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="facts">
            <div class="wrap">
                <h2>FACTS</h2>
                <p class="lead">Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit.</p>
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
                    <article><h3>1. Your skill</h3><p>Officiis eligendi itaque labore et dolorum mollitia officiis optio vero. Quisquam sunt adipisci omnis et ut.</p></article>
                    <article><h3>2. Your skill</h3><p>Officiis eligendi itaque labore et dolorum mollitia officiis optio vero. Quisquam sunt adipisci omnis et ut.</p></article>
                    <article><h3>3. Your skill</h3><p>Officiis eligendi itaque labore et dolorum mollitia officiis optio vero. Quisquam sunt adipisci omnis et ut.</p></article>
                    <article><h3>4. Your skill</h3><p>Officiis eligendi itaque labore et dolorum mollitia officiis optio vero. Quisquam sunt adipisci omnis et ut.</p></article>
                    <article><h3>5. Your skill</h3><p>Officiis eligendi itaque labore et dolorum mollitia officiis optio vero. Quisquam sunt adipisci omnis et ut.</p></article>
                </div>
            </div>
        </section>

        <section class="section" id="resume">
            <div class="wrap">
                <h2>RESUME</h2>
                <p class="lead">Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit.</p>
                <div class="resume-grid">
                    <div>
                        <h3>Sumary</h3>
                        <article class="block">
                            <h4>Brandon Johnson</h4>
                            <p>Innovative and deadline-driven Graphic Designer with 3+ years of experience designing and developing user-centered digital/print marketing material from initial concept to final, polished deliverable.</p>
                            <ul>
                                <li>Portland par 127,Orlando, FL</li>
                                <li>(123) 456-7891</li>
                                <li>alice.barkley@example.com</li>
                            </ul>
                        </article>
                        <h3>Education</h3>
                        <article class="block">
                            <h4>Master of Fine Arts &amp; Graphic Design</h4>
                            <p class="when">2015 - 2016</p>
                            <p>Rochester Institute of Technology, Rochester, NY</p>
                            <p>Qui deserunt veniam. Et sed aliquam labore tempore sed quisquam iusto autem sit. Ea vero voluptatum qui ut dignissimos deleniti nerada porti sand markend</p>
                        </article>
                        <article class="block">
                            <h4>Bachelor of Fine Arts &amp; Graphic Design</h4>
                            <p class="when">2010 - 2014</p>
                            <p>Rochester Institute of Technology, Rochester, NY</p>
                            <p>Quia nobis sequi est occaecati aut. Repudiandae et iusto quae reiciendis et quis Eius vel ratione eius unde vitae rerum voluptates asperiores voluptatem Earum molestiae consequatur neque etlon sader mart dila</p>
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
                <p class="lead">Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit.</p>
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
                <p class="lead">Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit.</p>
                <div class="services">
                    <article><h3>Lorem Ipsum</h3><p>Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi</p></article>
                    <article><h3>Sed Perspiciatis</h3><p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore</p></article>
                    <article><h3>Magni Dolores</h3><p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia</p></article>
                    <article><h3>Nemo Enim</h3><p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis</p></article>
                    <article><h3>Dele Cardo</h3><p>Quis consequatur saepe eligendi voluptatem consequatur dolor consequuntur</p></article>
                    <article><h3>Divera Don</h3><p>Modi nostrum vel laborum. Porro fugit error sit minus sapiente sit aspernatur</p></article>
                </div>
            </div>
        </section>

        <section class="section" id="testimonials">
            <div class="wrap">
                <h2>TESTIMONIALS</h2>
                <div class="quotes">
                    <article>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                        <h3>Wilma Hover</h3>
                        <p class="role-name">Example Inc. · Creator</p>
                    </article>
                    <article>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                        <h3>Wilma Hover</h3>
                        <p class="role-name">Example Inc. · Creator</p>
                    </article>
                    <article>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                        <h3>Hattie Nelson</h3>
                        <p class="role-name">Example Inc. · Game Designer</p>
                    </article>
                    <article>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                        <h3>John Doe</h3>
                        <p class="role-name">Example Inc. · Social Media Ninja</p>
                    </article>
                    <article>
                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.</p>
                        <h3>Mark Brown</h3>
                        <p class="role-name">Example Inc. · Social Media Ninja</p>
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
