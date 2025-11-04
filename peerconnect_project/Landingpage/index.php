<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FEU Roosevelt PeerConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Assuming these files are in the same folder -->
    <script src="tailwind.config.js"></script> 
    <link rel="stylesheet" href="style.css"> 
</head>
<body class="bg-background text-foreground font-sans antialiased">

    <nav class="fixed top-0 w-full bg-background/95 backdrop-blur-sm border-b border-border z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Anchor link to scroll to the top of the page -->
                <a href="#hero-section" class="flex items-center gap-3 group">
                    <div class="bg-gradient-to-br from-green to-gold p-2 rounded-lg group-hover:shadow-lg transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12l2 1 2-1M6 14l2 1 2-1M6 16l2 1 2-1"/></svg>
                    </div>
                    <div>
                        <h1 class="font-heading text-xl font-bold text-foreground">FEU Roosevelt</h1>
                        <p class="text-xs text-muted-foreground font-medium">PeerConnect</p>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <!-- Links for navigation (NOW USING RELATIVE PATHS: about.php) -->
                    <a href="about.php" class="text-sm font-medium text-foreground hover:text-green transition-colors">About</a>
                    <a href="contact.php" class="text-sm font-medium text-foreground hover:text-green transition-colors">Contact</a>
                    <a href="faq.php" class="text-sm font-medium text-foreground hover:text-green transition-colors">FAQs</a>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Login and Get Started both directing to the sign-up page (NOW USING RELATIVE PATHS: register.php) -->
                    <a href="register.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium transition-colors h-10 px-4 py-2 hover:bg-gray-100 hover:text-green">Login</a>
                    <a href="register.php" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-semibold transition-colors h-10 px-4 py-2 bg-gold hover:bg-gold/90 text-green shadow-md">Get Started</a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Added ID for the new anchor link navigation -->
    <section id="hero-section" class="relative min-h-screen flex items-center justify-center overflow-hidden pt-16">
        
        <div class="absolute inset-0 bg-cover bg-center h-full-viewport">
            <!-- Ensure image path is correct relative to index.php -->
            <img 
                src="src/pic.jpg" 
                alt="Students collaborating and learning" 
                class="w-full h-full object-cover" 
                onerror="this.style.backgroundColor='#006400'; this.style.color='#FFD700'; this.style.opacity='0.2';"
            />
        </div>
        
        <div class="absolute inset-0 bg-gradient-to-br from-green/90 via-green/80 to-gold/70"></div>
        
        <div class="container mx-auto px-6 relative z-10 py-32">
            <div class="max-w-4xl mx-auto text-center text-white animate-fade-in">
                <h1 class="font-heading text-5xl md:text-7xl font-extrabold mb-6 leading-tight drop-shadow-lg">
                    Empowering Students Through 
                    <span class="text-gold">Peer Learning</span>
                </h1>
                <p class="text-xl md:text-2xl mb-10 opacity-95 font-medium drop-shadow-md">
                    A platform for collaboration, mentorship, and growth—built by Student of FEUR
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                    <!-- 'Learn More' directs to privacy.php (NOW USING RELATIVE PATHS: privacy.php) -->
                    <a
                        href="privacy.php"
                        class="inline-flex items-center justify-center whitespace-nowrap rounded-full font-bold text-lg px-8 py-6 border-2 border-white text-white hover:bg-white hover:text-green transform transition duration-300 hover:scale-[1.02]"
                    >
                        Learn More
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-3xl mx-auto">
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-xl border border-white/20 hover-lift">
                        <h3 class="font-heading font-bold text-lg mb-2">Fortitude</h3>
                        <p class="text-sm opacity-90">Perseverance & Courage</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-xl border border-white/20 hover-lift">
                        <h3 class="font-heading font-bold text-lg mb-2">Excellence</h3>
                        <p class="text-sm opacity-90">Highest Standards</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-xl border border-white/20 hover-lift">
                        <h3 class="font-heading font-bold text-lg mb-2">Uprightness</h3>
                        <p class="text-sm opacity-90">Moral Integrity</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-xl border border-white/20 hover-lift">
                        <h3 class="font-heading font-bold text-lg mb-2">Resilience</h3>
                        <p class="text-sm opacity-90">Strength Through Challenges</p>
                    </div>
                </div>
            </div>
        </div>

        <svg
            class="absolute bottom-0 left-0 w-full"
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 1440 120"
            preserveAspectRatio="none"
        >
            <path
                fill="#ffffff"
                fill-opacity="1"
                d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z"
            ></path>
        </svg>
    </section>
    
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-fade-in">
                <h2 class="font-heading text-4xl md:text-5xl font-bold text-foreground mb-4">
                    Your Learning Journey
                </h2>
                <p class="text-lg text-muted-foreground max-w-2xl mx-auto">
                    Everything you need to succeed academically, all in one platform
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <div class="border border-border hover-lift bg-background p-8 text-center rounded-2xl shadow-lg">
                    <div class="bg-gradient-to-br from-green to-gold p-4 rounded-full w-fit mx-auto mb-6 text-white shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 22a2.5 2.5 0 0 0 0-5H9.5a2.5 2.5 0 0 1 0-5H4"/><path d="M12 2v20M20 2v20"/></svg>
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-foreground mb-4">
                        Request Tutoring
                    </h3>
                    <p class="text-muted-foreground leading-relaxed">
                        Connect with experienced peer tutors in your subjects. Schedule sessions that fit your learning style and availability.
                    </p>
                </div>
                
                <div class="border border-border hover-lift bg-background p-8 text-center rounded-2xl shadow-lg">
                    <div class="bg-gradient-to-br from-green to-gold p-4 rounded-full w-fit mx-auto mb-6 text-white shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10.5V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-foreground mb-4">
                        Earn Certification
                    </h3>
                    <p class="text-muted-foreground leading-relaxed">
                        Excel as a tutor and earn official certifications from FEU Roosevelt. Build your credentials while helping peers succeed.
                    </p>
                </div>
                
                <div class="border border-border hover-lift bg-background p-8 text-center rounded-2xl shadow-lg">
                    <div class="bg-gradient-to-br from-green to-gold p-4 rounded-full w-fit mx-auto mb-6 text-white shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-foreground mb-4">
                        Collaborate & Chat
                    </h3>
                    <p class="text-muted-foreground leading-relaxed">
                        Engage in real-time conversations, share notes, and build lasting study partnerships with fellow students.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-background">
        <div class="container mx-auto px-6">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-16 animate-fade-in">
                    <h2 class="font-heading text-4xl md:text-5xl font-bold text-foreground mb-4">
                        Our Mission & Vision
                    </h2>
                    <p class="text-lg text-muted-foreground max-w-3xl mx-auto">
                        Building a community of empowered learners through peer collaboration
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-12 mb-16">
                    <div class="bg-background p-8 rounded-2xl border border-green/30 hover-lift shadow-md">
                        <div class="bg-green p-3 rounded-full w-fit mb-6 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        </div>
                        <h3 class="font-heading text-2xl font-bold text-foreground mb-4">
                            Our Mission
                        </h3>
                        <p class="text-muted-foreground leading-relaxed">
                            To foster academic excellence through peer-to-peer learning, creating a supportive
                            ecosystem where FEU Roosevelt students can teach, learn, and grow together while
                            embodying our core values of Fortitude, Excellence, Uprightness, and Resilience.
                        </p>
                    </div>

                    <div class="bg-background p-8 rounded-2xl border border-gold/30 hover-lift shadow-md">
                        <div class="bg-gold p-3 rounded-full w-fit mb-6 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        </div>
                        <h3 class="font-heading text-2xl font-bold text-foreground mb-4">
                            Our Vision
                        </h3>
                        <p class="text-muted-foreground leading-relaxed">
                            To be the leading peer learning platform that transforms education through
                            meaningful collaboration, empowering every FEU Roosevelt student to reach their
                            full potential and become responsible, future-ready citizens.
                        </p>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-green via-green to-gold p-12 rounded-3xl text-center text-white shadow-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-6 drop-shadow-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.23 3-6.5C22 3.5 19.5 2 17.5 2H17c-1.5 0-3.1.2-4.5 1.7A8.5 8.5 0 0 0 5 6.5C5 9.77 6.51 11.54 8 13"/></svg>
                    <h3 class="font-heading text-3xl font-bold mb-4 drop-shadow-md">
                        Join Our Learning Community
                    </h3>
                    <p class="text-lg mb-8 opacity-90 max-w-2xl mx-auto drop-shadow-sm">
                        Whether you're seeking help or ready to share your knowledge, PeerConnect is your
                        gateway to academic success and meaningful connections.
                    </p>
                    <!-- 'Discover More About Us' button directs to about.php (NOW USING RELATIVE PATHS: about.php) -->
                    <a
                        href="about.php"
                        class="inline-flex items-center justify-center whitespace-nowrap rounded-full font-bold text-lg px-8 py-6 bg-white text-green hover:bg-white/90 shadow-xl transform transition duration-300 hover:scale-[1.02]"
                    >
                        Discover More About Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-secondary text-secondary-foreground">
        <div class="container mx-auto px-6 py-16">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="bg-gold p-2 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12l2 1 2-1M6 14l2 1 2-1M6 16l2 1 2-1"/></svg>
                        </div>
                        <div>
                            <h3 class="font-heading text-lg font-bold">FEU Roosevelt</h3>
                            <p class="text-xs opacity-80">PeerConnect</p>
                        </div>
                    </div>
                    <p class="text-sm opacity-80 leading-relaxed">
                        Empowering responsible citizens through education — building resilience, integrity, and competence.
                    </p>
                </div>

                <div>
                    <h4 class="font-heading text-lg font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-3">
                        <li class="hover:text-gold"><a href="about.php" class="text-sm opacity-80 hover:opacity-100 transition-all">About Us</a></li>
                        <li class="hover:text-gold"><a href="faq.php" class="text-sm opacity-80 hover:opacity-100 transition-all">FAQs</a></li>
                        <li class="hover:text-gold"><a href="contact.php" class="text-sm opacity-80 hover:opacity-100 transition-all">Contact Support</a></li>
                        <!-- Privacy Policy link points to a new page (NOW USING RELATIVE PATHS: privacy.php) -->
                        <li class="hover:text-gold"><a href="privacy.php" class="text-sm opacity-80 hover:opacity-100 transition-all">Privacy Policy</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-heading text-lg font-bold mb-4">For Students</h4>
                    <ul class="space-y-3">
                        <!-- All links in this section now direct to the register.php page (NOW USING RELATIVE PATHS: register.php) -->
                        <li class="hover:text-gold"><a href="register.php" class="text-sm opacity-80 hover:opacity-100 transition-all">Register as Student</a></li>
                        <li class="hover:text-gold"><a href="register.php" class="text-sm opacity-80 hover:opacity-100 transition-all">Become a Tutor</a></li>
                        <li class="hover:text-gold"><a href="register.php" class="text-sm opacity-80 hover:opacity-100 transition-all">Student Login</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-heading text-lg font-bold mb-4">Stay Connected</h4>
                    <div class="flex gap-3 mb-6">
                        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="bg-white/10 p-2 rounded-lg hover:bg-gold transition-all hover:text-green">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M18.89 20.35h-3.6V24h-4.32v-3.65H8.32V12.76h3.6V9.45c0-3.65 2.19-5.63 5.46-5.63 1.55 0 3.06.12 3.47.22v3.8h-2.26c-1.78 0-2.12.85-2.12 2.08v2.55h4.24l-.68 3.59z"/></svg>
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="bg-white/10 p-2 rounded-lg hover:bg-gold transition-all hover:text-green">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><rect width="18" height="18" x="3" y="3" rx="5" ry="5"/><path d="M17.5 6.5h.01"/><path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10z"/></svg>
                        </a>
                        <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="bg-white/10 p-2 rounded-lg hover:bg-gold transition-all hover:text-green">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 2.573a2.476 2.476 0 0 0-1.748-.916c-1.205-.323-2.613-.502-4.867-.502h-4.084c-2.254 0-3.662.179-4.867.502a2.476 2.476 0 0 0-1.748.916 2.476 2.476 0 0 0-.916 1.748c-.323 1.205-.502 2.613-.502 4.867v4.084c0 2.254.179 3.662.502 4.867.243.916.678 1.54 1.144 1.933a3.543 3.543 0 0 0 1.933 1.144c1.205.323 2.613.502 4.867.502h4.084c2.254 0 3.662-.179 4.867-.502a2.476 2.476 0 0 0 1.748-.916 2.476 2.476 0 0 0 .916-1.748c.323-1.205.502-2.613.502-4.867V9.22c0-2.254-.179-3.662-.502-4.867a2.476 2.476 0 0 0-.916-1.748zM9.93 15.63V8.37l6.63 3.63-6.63 3.63z"/></svg>
                        </a>
                    </div>
                    <div class="flex items-center gap-2 text-sm opacity-80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><path d="M22 6l-10 7L2 6"/></svg>
                        <a href="mailto:peerconnect@feuroosevelt.edu.ph" class="hover:text-gold transition-colors">
                            peerconnect@feuroosevelt.edu.ph
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/10 pt-8 text-center">
                <p class="text-sm opacity-80">
                    © <span id="currentYear"></span> FEU Roosevelt PeerConnect. All rights reserved. | Empowering students through peer learning.
                </p>
            </div>
        </div>
    </footer>
    <script>
        // Separate script to update the current year
        document.getElementById('currentYear').textContent = new Date().getFullYear();
    </script>
</body>
</html>
