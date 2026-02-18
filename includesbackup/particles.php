<div id="particles-js" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;"></div>

<!-- Additional Styles for Container -->
<style>
    /* Ensure the container covers the whole screen */
    body, html {
        margin: 0;
        padding: 0;
        height: 100%;
        overflow: hidden;
    }

    #particles-js {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1; /* Makes sure particles stay in the background */
    }
</style>

<!-- Include tsParticles CDN (for animations) -->
<script src="https://cdn.jsdelivr.net/npm/tsparticles@2.0.0/dist/tsparticles.bundle.min.js"></script>

<!-- JavaScript to Configure Particles (Pattern of Crisscrossing Lines) -->
<script>
    tsParticles.load("particles-js", {
        particles: {
            number: {
                value: 80, // Number of particles
                density: {
                    enable: true,
                    value_area: 800
                }
            },
            shape: {
                type: "line", // Crisscrossing lines
            },
            opacity: {
                value: 0.5, // Semi-transparent particles
                random: true,
                anim: {
                    enable: true,
                    speed: 0.3,
                    opacity_min: 0.1,
                }
            },
            size: {
                value: 3, // Size of the lines
                random: true,
            },
            move: {
                enable: true,
                speed: 0.5, // Movement speed of the lines
                direction: "none",
                random: false,
                straight: true,
                out_mode: "out",
                bounce: false
            }
        },
        interactivity: {
            events: {
                onhover: {
                    enable: true,
                    mode: "repulse" // Repulse effect on hover
                },
            },
        },
        retina_detect: true
    });
</script>
