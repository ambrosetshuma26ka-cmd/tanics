<?php
// about.php
// Include the header and footer files
include 'includes/header.php';
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    color: #333;
    background: #f7f7f7;
    overflow-x: hidden;
}

section {
    padding: 60px 20px;
    position: relative;
    z-index: 1;
}

.section-title {
    font-size: 2.5rem;
    color: #C8102E;
    margin-bottom: 20px;
    position: relative;
    display: inline-block;
}

.section-title::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background: #000;
    margin-top: 5px;
    transition: width 0.3s ease-in-out;
}

.section-title:hover::after {
    width: 100px;
    background: #C8102E;
}

.hero {
    background: linear-gradient(135deg, #C8102E, #8A0F23);
    color: white;
    text-align: center;
    padding: 100px 20px;
    animation: fadeIn 2s ease-in;
}

.hero h1 {
    font-size: 3rem;
    margin: 0;
    animation: slideIn 1.5s ease-out;
}

.hero p {
    font-size: 1.2rem;
    margin-top: 20px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    animation: fadeIn 2.5s ease-in;
}

@keyframes slideIn {
    from { transform: translateY(-50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    z-index: 2;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 16px 30px rgba(0,0,0,0.2);
}

.card h3 {
    color: #C8102E;
    margin-top: 0;
}

.card p {
    margin-bottom: 0;
}

/* Animated background circles */
.circle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.1;
    z-index: 0;
    animation: float 10s infinite ease-in-out;
}

.circle.one {
    width: 200px;
    height: 200px;
    background: #C8102E;
    top: 10%;
    left: -5%;
}

.circle.two {
    width: 300px;
    height: 300px;
    background: #000;
    bottom: -15%;
    right: -10%;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}
</style>

<div class="circle one"></div>
<div class="circle two"></div>

<section class="hero">
    <h1>About Us</h1>
    <p>We deliver innovative, turnkey engineering solutions powered by top-tier consulting engineers and expert artisans. Our aim: exceed expectations with sustainable excellence.</p>
</section>

<section>
    <h2 class="section-title">Our Strengths</h2>
    <div class="grid">
        <div class="card">
            <h3>Mechanical Engineering</h3>
            <p>Robust design, development, and maintenance services for complex systems and plants.</p>
        </div>
        <div class="card">
            <h3>Electrical Engineering</h3>
            <p>Cutting-edge electrical systems for industrial, commercial, and infrastructure projects.</p>
        </div>
        <div class="card">
            <h3>Instrumentation & Control</h3>
            <p>Precise automation and control solutions ensuring optimal plant performance.</p>
        </div>
        <div class="card">
            <h3>Civil & Structural</h3>
            <p>Strong infrastructure foundation through expertly planned and executed structures.</p>
        </div>
        <div class="card">
            <h3>Geo Informatics</h3>
            <p>Advanced spatial data analysis supporting engineering and environmental projects.</p>
        </div>
        <div class="card">
            <h3>CAD Drafting</h3>
            <p>Professional CAD services for precise and comprehensive design documentation.</p>
        </div>
    </div>
</section>

<section>
    <h2 class="section-title">How We Work</h2>
    <div class="grid">
        <div class="card">
            <h3>Consulting & Design</h3>
            <p>Feasibility studies, concept development, and detailed engineering design tailored to client needs.</p>
        </div>
        <div class="card">
            <h3>Maintenance & Shutdowns</h3>
            <p>Planned shutdowns, emergency repairs, and ongoing maintenance for optimized plant uptime.</p>
        </div>
        <div class="card">
            <h3>Project Execution</h3>
            <p>End-to-end management of engineering projects from procurement to commissioning.</p>
        </div>
        <div class="card">
            <h3>Materials & Cost</h3>
            <p>Smart procurement and cost engineering ensuring project efficiency and value.</p>
        </div>
    </div>
</section>

<section>
    <h2 class="section-title">Key Projects</h2>
    <div class="grid">
        <div class="card">
            <h3>Process Plant Installations</h3>
            <p>Delivered full-scope plant setups including platinum, coal, and diamond treatment facilities.</p>
        </div>
        <div class="card">
            <h3>Building Services</h3>
            <p>Specialized installations in HVAC, water, and fire protection systems across various industries.</p>
        </div>
        <div class="card">
            <h3>Men on Site</h3>
            <p>Deployed expert teams for client plant operations, maintenance, and reliability improvements.</p>
        </div>
        <div class="card">
            <h3>Reliability Engineering</h3>
            <p>Engineered solutions based on RCA/RBO methods reducing costs and maximizing uptime.</p>
        </div>
    </div>
</section>

<script>
// Visual effect on scroll
const cards = document.querySelectorAll('.card');
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            entry.target.style.opacity = 1;
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, {
    threshold: 0.1
});

cards.forEach(card => {
    card.style.opacity = 0;
    card.style.transform = 'translateY(50px)';
    observer.observe(card);
});
</script>

<?php include 'includes/footer.php'; ?>
