<!-- index.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dev Collab - Connect, Collaborate, Create</title>
    <link rel="stylesheet" href="{{ url('/assets/style.css') }}" />
</head>
<body>
    <!-- Navbar -->
    <header class="navbar">
        <a href="index.html" class="logo">DevCollab</a>
        <ul>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="#projects">Projects</a></li>
            {{-- <li><a href="{{ url('/freelance/dashboard')}}">Freelance</a></li> --}}
            <li><a href="{{ url('/dev_collab/about') }}">About</a></li>
            <li><a href="{{ url('/user/login') }}" class="btn">Login</a></li>
        </ul>
    </header>
    <!-- Hero Section -->
    <section class="hero">
        <h1>Collaborate. Build. Grow.</h1>
        <p>Join DevCollab to find collaborators, grow your skills, and build real-world projects.</p>
        <a href="{{ url('/user/signup/create') }}" class="cta-btn">Get Started</a>
    </section>
    <!-- Add after Hero Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat">
                <h3>{{ $DeveloperCount  }}</h3>
                <p>Developers Joined</p>
            </div>
            <div class="stat">
                <h3>{{ $ProjectCount }}</h3>
                <p>Projects Completed</p>
            </div>
            <div class="stat">
                <h3>{{ $CertificateCount }}</h3>
                <p>Certificate Recevied</p>
            </div>
        </div>
    </section>
    <!-- How It Works -->
    <section class="how-it-works">
        <h2>How It Works</h2>
        <div class="steps">
            <div class="step"><i>🔍</i>
                <p>Find Projects</p>
            </div>
            <div class="step"><i>✍</i>
                <p>Join or Post Projects</p>
            </div>
            <div class="step"><i>⚙️</i>
                <p>Collaborate & Contribute</p>
            </div>
            <div class="step"><i>🏆</i>
                <p>Earn Experience</p>
            </div>
        </div>
    </section>
    <!-- Features -->
    <section class="features">
        <h2>Platform Features</h2>
        <div class="feature-grid">
            <div class="feature-card">Post & Find Projects</div>
            <div class="feature-card">Free Internships</div>
            <div class="feature-card">Freelance Tasks</div>
            <div class="feature-card">Task Boards</div>
            <div class="feature-card">Certificates</div>
            <div class="feature-card">Profile Dashboard</div>
        </div>
    </section>
    <!-- Owners Section -->
    <section class="owners">
        <h2>Meet The Owners</h2>
        <div class="owner-cards">
            <div class="owner-card">
                <img src="https://i.pravatar.cc/100?img=1" alt="Owner 1" />
                <p>John Doe</p>
                <span>Founder & CEO</span>
            </div>
            <div class="owner-card">
                <img src="https://i.pravatar.cc/100?img=2" alt="Owner 2" />
                <p>Jane Smith</p>
                <span>Co-Founder & CTO</span>
            </div>
            <div class="owner-card">
                <img src="https://i.pravatar.cc/100?img=3" alt="Owner 3" />
                <p>Mark Lee</p>
                <span>Lead Developer</span>
            </div>
            <div class="owner-card">
                <img src="https://i.pravatar.cc/100?img=4" alt="Owner 4" />
                <p>Lucy Brown</p>
                <span>Community Manager</span>
            </div>
        </div>
    </section>
    <!-- Featured Projects Section -->
    <section class="projects" id="projects">
        <div class="container">
            <h2>Featured Projects</h2>
            <!-- Category Filters -->
            <div class="project-filters">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="web">Web Dev</button>
                <button class="filter-btn" data-filter="mobile">Mobile</button>
                <button class="filter-btn" data-filter="ai">AI/ML</button>
                <button class="filter-btn" data-filter="design">Design</button>
            </div>
            <!-- Project Grid -->
            <div class="project-grid">
                <!-- Card 1 -->
                <div class="project-card" data-category="ai">
                    <img src="https://via.placeholder.com/300x180?text=AI+Chatbot" alt="AI Chatbot" />
                    <div class="project-info">
                        <h3>AI Chatbot</h3>
                        <p class="tech-tags">
                            <span>React</span><span>Node.js</span><span>TensorFlow</span>
                        </p>
                        <div class="progress-bar">
                            <div class="progress" style="width: 45%;"></div>
                        </div>
                        <p class="progress-text">45% Complete</p>
                        <a href="login.html" class="btn join-btn">Join Now</a>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="project-card" data-category="web">
                    <img src="https://via.placeholder.com/300x180?text=Portfolio+Site" alt="Portfolio Site" />
                    <div class="project-info">
                        <h3>Portfolio Website</h3>
                        <p class="tech-tags">
                            <span>HTML</span><span>CSS</span><span>JavaScript</span>
                        </p>
                        <div class="progress-bar">
                            <div class="progress" style="width: 80%;"></div>
                        </div>
                        <p class="progress-text">80% Complete</p>
                        <a href="login.html" class="btn join-btn">Join Now</a>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="project-card" data-category="mobile">
                    <img src="https://via.placeholder.com/300x180?text=Flutter+E-Commerce" alt="Flutter E-Commerce" />
                    <div class="project-info">
                        <h3>Flutter E‑Commerce</h3>
                        <p class="tech-tags">
                            <span>Flutter</span><span>Dart</span><span>Firebase</span>
                        </p>
                        <div class="progress-bar">
                            <div class="progress" style="width: 30%;"></div>
                        </div>
                        <p class="progress-text">30% Complete</p>
                        <a href="login.html" class="btn join-btn">Join Now</a>
                    </div>
                </div>
            </div>
            <!-- View All CTA -->
            <div class="view-all">
                <a href="login.html" class="btn cta-btn">View All Projects</a>
            </div>
        </div>
    </section>
    <!-- Freelance Tasks -->
    <section class="freelance">
        <h2>Freelance Opportunities</h2>
        <div class="task-list">
            <div class="task">
                <h4>Build Admin Dashboard</h4>
                <p>Payment: $50</p>
                <a href="#" class="apply-btn">Apply Now</a>
            </div>
            <div class="task">
                <h4>Fix UI Bugs</h4>
                <p>Payment: $20</p>
                <a href="#" class="apply-btn">Apply Now</a>
            </div>
            <div class="task">
                <h4>Fix UI Bugs</h4>
                <p>Payment: $20</p>
                <a href="#" class="apply-btn">Apply Now</a>
            </div>
        </div>
    </section>
    <!-- Testimonials -->
    <section class="testimonials">
        <h2>What Developers Say</h2>
        <div class="testimonial-cards">
            <div class="testimonial">
                <img src="https://i.pravatar.cc/100?img=1" alt="Sara" />
                <p>"This platform helped me get hands-on experience on real projects!"</p>
                <strong>- Sara</strong>
            </div>
            <div class="testimonial">
                <img src="https://i.pravatar.cc/100?img=2" alt="Ali" />
                <p>"I found amazing collaborators and improved my skills a lot."</p>
                <strong>- Ali</strong>
            </div>
            <div class="testimonial">
                <img src="https://i.pravatar.cc/100?img=2" alt="Aliza" />
                <p>"I found amazing collaborators and improved my skills a lot."</p>
                <strong>- Ali</strong>
            </div>
        </div>
    </section>
    <section class="newsletter">
        <h2>Stay Updated</h2>
        <p>Get new project listings and opportunities in your inbox.</p>
        <form class="newsletter-form">
            <input type="email" placeholder="Enter your email" required>
            <button type="submit">Subscribe</button>
        </form>
    </section>
    <!-- CTA -->
    <section class="cta-section">
        <h2>Ready to start your dev journey?</h2>
        <a href="{{ url('/user/signup/create') }}" class="cta-btn">Sign Up Now</a>
    </section>
    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 DevCollab. All rights reserved.</p>
        <div class="social-icons">
            <a href="#">Facebook</a> |
            <a href="#">Twitter</a> |
            <a href="#">LinkedIn</a>
        </div>
    </footer>
    <!-- JS for Project Filters -->
    <script>
        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.project-card');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filter = btn.dataset.filter;
                cards.forEach(card => {
                    card.style.display = (filter === 'all' || card.dataset.category === filter) ?
                        'block' : 'none';
                });
            });
        });
    </script>
</body>
</html>