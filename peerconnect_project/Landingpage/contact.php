<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - FEU Roosevelt PeerConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    </head>
<body class="bg-gray-50 text-foreground font-sans antialiased pt-24">
    <div class="container mx-auto px-6 py-12 max-w-5xl">
        <h1 class="text-5xl font-extrabold text-green mb-4">Get in Touch</h1>
        <p class="text-xl text-muted-foreground mb-12">
            Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.
        </p>

        <div class="grid md:grid-cols-2 gap-12">
            <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100">
                <h2 class="text-3xl font-bold text-gold mb-6">Send us a Message</h2>
                <form action="#" method="POST" class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" id="name" placeholder="Your name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green focus:ring-green p-3 border">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" placeholder="your@email.com" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green focus:ring-green p-3 border">
                    </div>
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                        <input type="text" name="subject" id="subject" placeholder="What is this about?" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green focus:ring-green p-3 border">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                        <textarea name="message" id="message" rows="4" placeholder="Your message..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green focus:ring-green p-3 border"></textarea>
                    </div>
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-3 bg-green text-base font-medium text-white hover:bg-green/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green">
                        Send Message
                    </button>
                </form>
            </div>

            <div class="space-y-8 p-8 bg-white rounded-xl shadow-lg border border-gray-100">
                <div class="space-y-2">
                    <h3 class="text-2xl font-bold text-green">Address</h3>
                    <p class="text-lg text-gray-700 font-medium">FEU Roosevelt</p>
                    <p class="text-md text-gray-600">Cainta, Rizal, Philippines</p>
                </div>

                <div class="space-y-2">
                    <h3 class="text-2xl font-bold text-green">Email</h3>
                    <p class="text-lg text-gray-700 font-medium"><a href="mailto:support@feurosevelt.edu.ph" class="text-gold hover:underline">support@feurosevelt.edu.ph</a></p>
                </div>

                <div class="space-y-2">
                    <h3 class="text-2xl font-bold text-green">Phone</h3>
                    <p class="text-lg text-gray-700 font-medium">+63 (2) 1234 5678</p>
                </div>

                <div class="space-y-2">
                    <h3 class="text-2xl font-bold text-green">Office Hours</h3>
                    <p class="text-lg text-gray-700 font-medium">Monday - Friday: <span class="block text-gold">8:00 AM - 5:00 PM</span></p>
                    <p class="text-lg text-gray-700 font-medium">Saturday: <span class="block text-gold">9:00 AM - 1:00 PM</span></p>
                    <p class="text-lg text-gray-700 font-medium">Sunday: <span class="block text-gold">Closed</span></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>