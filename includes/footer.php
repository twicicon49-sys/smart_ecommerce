<?php // includes/footer.php ?>
    <footer class="site-footer">
        <div class="footer-inner">
            <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="<?php echo APP_URL; ?>/js/global.js"></script>
    <?php if (!empty($page_js)): ?>
    <script src="<?php echo APP_URL; ?>/<?php echo $page_js; ?>"></script>
    <?php endif; ?>

    <script>
        window.ChatWidgetConfig = {

            // WEBHOOK — your n8n endpoint
            webhook: {
                url: 'https://n8n.srv1708907.hstgr.cloud/webhook/6c1dd882-c279-4427-a62b-36414585c93b/chat',
                route: 'general'
            },

            // BRANDING — all visible text and imagery
            branding: {
                // Header
                logo: '<?php echo APP_URL; ?>/images/logo.jpg', // Automatically uses your app's base URL path
                name: '<?php echo APP_NAME; ?> Support',        

                // Welcome screen
                welcomeText: 'Hi 👋, welcome to <?php echo APP_NAME; ?>!',          
                responseTimeText: 'Our AI team typically responds instantly', 

                // Launcher button (bottom-right pill)
                launcherText: 'Chat with us',       

                // Registration form (shown before the chat starts)
                registrationTitle: 'Please enter your details to start chatting',
                nameLabel: 'Name',                
                namePlaceholder: 'Your name',     
                emailLabel: 'Email',              
                emailPlaceholder: 'Your email address', 
                submitText: 'Continue to Chat',   

                // Chat input area
                inputPlaceholder: 'Ask about delivery, products, or stock...', 

                // Footer credit (set text to '' to hide)
                poweredBy: {
                    text: 'Powered by n8n',
                    link: 'https://n8n.partnerlinks.io/fabimarkl'
                }
            },

            // STYLE — colors, layout, dimensions
            style: {
                primaryColor: '#0ea5e9',          // Main brand color
                secondaryColor: '#0f2d56',        // Darker variant
                backgroundColor: '#ffffff',       // Chat window background
                fontColor: '#333333',             // Main text color
                position: 'right',                // Launcher position

                chatWindowWidth: '380px',         
                chatWindowHeight: '580px'         
            },

            // SUGGESTED QUESTIONS — quick-tap options for your e-commerce users
            suggestedQuestions: [
                'Do you offer same-day delivery in Nairobi?',
                'How can I track my order?',
                'What is your return policy on electronics?'
            ]
        };
    </script>

    <script src="https://zethvpsflljaugvlrmzv.supabase.co/functions/v1/widget"></script>
</body>
</html>