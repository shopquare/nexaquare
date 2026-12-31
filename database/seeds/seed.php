<?php

declare(strict_types=1);

function run_seed(PDO $pdo): void
{
    $pdo->beginTransaction();
    try {
        // 1. Roles
        $roles = [
            ['Super Admin', 'super_admin', 'Full system access across all modules'],
            ['Admin', 'admin', 'Manage content, leads, users, and settings'],
            ['Editor', 'editor', 'Manage pages, services, and blog posts'],
            ['Customer', 'customer', 'Client cabinet access'],
        ];
        $stmtRole = $pdo->prepare('INSERT IGNORE INTO roles (name, slug, description) VALUES (?, ?, ?)');
        foreach ($roles as $r) {
            $stmtRole->execute($r);
        }

        $superRoleId = (int) $pdo->query("SELECT id FROM roles WHERE slug = 'super_admin'")->fetchColumn();
        $custRoleId = (int) $pdo->query("SELECT id FROM roles WHERE slug = 'customer'")->fetchColumn();

        // 2. Users (password_hash)
        $stmtUser = $pdo->prepare('INSERT IGNORE INTO users (role_id, name, email, password_hash, status) VALUES (?, ?, ?, ?, ?)');
        $stmtUser->execute([$superRoleId, 'Shree Kant Yadav', 'admin@nexaquare.com', password_hash('Admin@123', PASSWORD_DEFAULT), 'active']);
        $stmtUser->execute([$custRoleId, 'Demo Client', 'customer@nexaquare.com', password_hash('Customer@123', PASSWORD_DEFAULT), 'active']);

        // 3. Settings
        $settings = [
            ['site_name', 'NexaQuare', 'general', 'text'],
            ['site_tagline', 'Silent Partner. Smart Solutions.', 'general', 'text'],
            ['site_logo', 'assets/images/cropped-Nexa_Quare_Logo-1-255x59.webp', 'branding', 'text'],
            ['site_favicon', 'assets/images/cropped-nexa_quare_icon.webp', 'branding', 'text'],
            ['contact_email', 'hey@nexaquare.com', 'contact', 'email'],
            ['careers_email', 'careers@nexaquare.com', 'contact', 'email'],
            ['contact_phone', '+91 8840844737', 'contact', 'text'],
            ['contact_address', 'Goplapur, New Shivpuri Colony, Gorakhpur, Uttar Pradesh', 'contact', 'textarea'],
            ['hero_title', 'Modern IT & Tech Service Solution', 'home', 'text'],
            ['hero_subtitle', 'We design and deliver reliable, scalable IT solutions that empower your brand to shine. From product development to infrastructure, our white-label technology adapts to your goals—elegant, efficient, and built to stay unseen. Behind every successful brand is a silent force driving innovation. That’s us.', 'home', 'textarea'],
            ['stat_satisfaction', '70', 'stats', 'number'],
            ['stat_clients', '1', 'stats', 'number'],
            ['stat_projects', '1', 'stats', 'number'],
            ['stat_hours', '1', 'stats', 'number'],
            ['footer_copyright', 'Copyright © 2026 NexaQuare | Powered by NexaQuare', 'general', 'text'],
        ];
        $stmtSet = $pdo->prepare('INSERT IGNORE INTO settings (setting_key, setting_value, setting_group, setting_type) VALUES (?, ?, ?, ?)');
        foreach ($settings as $s) {
            $stmtSet->execute($s);
        }

        // 4. Modules
        $modules = [
            ['Pages & CMS', 'pages', 'Dynamic page metadata and content management', 1],
            ['Services', 'services', 'Service offerings and monthly retainer plans', 1],
            ['Products (EduQuare)', 'products', 'Digital products and annual pricing plans', 1],
            ['Blog & Insights', 'blogs', 'Articles and category filtering', 1],
            ['Leads & Quotes', 'leads', 'Quote requests, contact messages, and newsletter', 1],
            ['Customer Cabinet', 'cabinet', 'Client portal and authentication', 1],
        ];
        $stmtMod = $pdo->prepare('INSERT IGNORE INTO modules (name, slug, description, is_active) VALUES (?, ?, ?, ?)');
        foreach ($modules as $m) {
            $stmtMod->execute($m);
        }

        // 5. Navigation Items (seed only if empty)
        if ((int) $pdo->query('SELECT COUNT(*) FROM navigation_items')->fetchColumn() === 0) {
            $insNav = $pdo->prepare('INSERT INTO navigation_items (parent_id, location, label, url, sort_order) VALUES (?, ?, ?, ?, ?)');
            $insNav->execute([null, 'header', 'Home', '/', 1]);
            $insNav->execute([null, 'header', 'Products', '/products', 2]);
            $prodId = (int) $pdo->lastInsertId();
            $insNav->execute([$prodId, 'header', 'EduQuare', '/products/eduquare', 1]);
            $insNav->execute([$prodId, 'header', 'SecureGate', '/products/securegate', 2]);
            $insNav->execute([null, 'header', 'Services', '/services', 3]);
            $insNav->execute([null, 'header', 'Why Us', '/why-us', 4]);
            $insNav->execute([null, 'header', 'Customers', '/customers', 5]);
            $insNav->execute([null, 'header', 'About Us', '/about-us', 6]);
            $aboutId = (int) $pdo->lastInsertId();
            $insNav->execute([$aboutId, 'header', 'Our Team', '/about-us#our-team', 1]);
            $insNav->execute([null, 'header', 'Careers', '/careers', 7]);
            $insNav->execute([null, 'header', 'Blogs', '/blogs', 8]);
            $insNav->execute([null, 'header', 'Contact Us', '/contact-us', 9]);

            $footerQuick = [
                ['Home', '/', 1],
                ['Products', '/products', 2],
                ['Services', '/services', 3],
                ['Why Us', '/why-us', 4],
                ['Customers', '/customers', 5],
                ['About Us', '/about-us', 6],
                ['Careers', '/careers', 7],
                ['Blogs', '/blogs', 8],
                ['Contact Us', '/contact-us', 9],
                ['Customer Cabinet', '/customer-cabinet', 10],
            ];
            foreach ($footerQuick as $fq) {
                $insNav->execute([null, 'footer_quick', $fq[0], $fq[1], $fq[2]]);
            }

            $footerRes = [
                ['EduQuare School ERP', '/products', 1],
                ['White-Label IT Services', '/services', 2],
                ['Frequently Asked Questions', '/about-us#faq', 3],
                ['Admin Console', '/admin', 4],
            ];
            foreach ($footerRes as $fr) {
                $insNav->execute([null, 'footer_resources', $fr[0], $fr[1], $fr[2]]);
            }
        }

        // 6. Pages
        $pages = [
            ['home', 'NexaQuare - White Label Web Development Company', 'Modern IT & Tech Service Solution Creation. Reliable, scalable white-label IT solutions.', 'Modern IT & Tech Service Solution', 'White-label technology built to stay unseen.'],
            ['products', 'Our Digital Products - NexaQuare', 'EduQuare All-in-One School Management System powered by NexaQuare.', 'Transform Your School’s Efficiency with EduQuare', 'The All-in-One School Management System designed to simplify administration, empower teachers, and connect parents—powered by NexaQuare.'],
            ['services', 'Services - NexaQuare', 'White-label IT services, data analytics, and managed solutions by NexaQuare.', 'Services', 'Scalable, white-label IT solutions, digital engineering, and managed services designed for modern agencies and enterprises.'],
            ['why-us', 'Why Us - NexaQuare', 'Why partner with NexaQuare for scalable white-label IT solutions.', 'Why Us', 'Why businesses and agencies choose NexaQuare as their silent technical partner.'],
            ['customers', 'Our Customers - NexaQuare', 'Trusted partners and customers powered by NexaQuare.', 'Our Customers', 'Trusted by growing brands, agencies, and educational institutions.'],
            ['about-us', 'About Us - NexaQuare', 'Learn about NexaQuare, our founder, leadership team, core values, and FAQs.', 'About Us', 'The invisible force helping brands move boldly into the digital future.'],
            ['careers', 'Careers - NexaQuare', 'Join NexaQuare — future opportunities and careers.', 'Join NexaQuare', 'We love working with smart, curious, and driven people.'],
            ['blogs', 'Blogs - NexaQuare', 'Insights and articles from NexaQuare.', 'Blogs', 'Insights on white-label development, EduQuare school ERP, and scalable IT systems.'],
            ['contact-us', 'Contact Us - NexaQuare', 'Contact NexaQuare for white-label web development and EduQuare demos.', 'Contact', 'Have a Question? Contact Us!'],
            ['customer-cabinet', 'Customer Cabinet - NexaQuare', 'Sign in to your NexaQuare Customer Cabinet.', 'Customer Cabinet', 'Access your NexaQuare client portal, bookings, and project updates.'],
        ];
        $stmtPage = $pdo->prepare('INSERT IGNORE INTO pages (slug, title, meta_description, hero_title, hero_subtitle) VALUES (?, ?, ?, ?, ?)');
        foreach ($pages as $p) {
            $stmtPage->execute($p);
        }

        // 7. Services
        $services = [
            ['Smart Digital Solutions', 'smart-digital-solutions', 'We design intelligent, adaptable systems that integrate seamlessly with your brand. From automation to optimization, our technology works quietly behind your success.', 'assets/images/service-1.webp', 'Featured', 1, 1],
            ['Predict. Adapt. Evolve.', 'predict-adapt-evolve', 'Turn complex information into clear, actionable insights. From trends to forecasts, our data intelligence solutions help your brand stay two steps ahead.', 'assets/images/service-2.webp', 'Featured', 1, 2],
            ['Reliable Development Partner', 'reliable-development-partner', 'We build, maintain, and evolve your products with precision and trust. Behind every great platform, there’s solid code — and that’s what we deliver.', 'assets/images/service-3.webp', 'Featured', 1, 3],
            ['White-Label Web Development', 'white-label-web-development', 'Fast, responsive, SEO-ready websites and web applications built silently under your brand identity.', 'assets/images/icon-1.webp', 'Core', 0, 4],
            ['Custom Software & ERP', 'custom-software-erp', 'Modular business platforms, school ERPs, and internal tools engineered for reliability and scale.', 'assets/images/icon-2.webp', 'Core', 0, 5],
            ['Cloud & Infrastructure', 'cloud-infrastructure', 'Resilient hosting, automated backups, and CI/CD pipelines that keep your platforms online 24/7.', 'assets/images/icon-3.webp', 'Core', 0, 6],
            ['Digital Marketing Tech', 'digital-marketing-tech', 'Conversion-focused landing pages, analytics instrumentation, and campaign automation.', 'assets/images/icon-4.webp', 'Core', 0, 7],
            ['Planning & Architecture', 'planning-architecture', 'Technical roadmapping, UI/UX wireframing, and system architecture built for long-term maintainability.', 'assets/images/icon-5.webp', 'Core', 0, 8],
            ['Dedicated Support', 'dedicated-support', 'Proactive maintenance, security monitoring, and rapid turnaround for growing teams.', 'assets/images/icon-6.webp', 'Core', 0, 9],
        ];
        $stmtSvc = $pdo->prepare('INSERT IGNORE INTO services (title, slug, summary, icon, category, is_featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ($services as $sv) {
            $stmtSvc->execute($sv);
        }

        // 8. Products & Pricing Plans
        $stmtProd = $pdo->prepare('INSERT IGNORE INTO products (name, slug, tagline, description, image, features_json) VALUES (?, ?, ?, ?, ?, ?)');
        $eduFeatures = json_encode([
            'administrators' => [
                ['Smart Admissions', 'Paperless admission forms and document management.'],
                ['Fee Management', 'Automated invoicing, online payment gateway integration, and pending fee alerts.'],
                ['HR & Payroll', 'Manage staff attendance, leave requests, and salary processing in one click.'],
                ['Inventory & Transport', 'Track school assets and manage bus routes with real-time GPS integration.'],
            ],
            'teachers' => [
                ['Digital Attendance', 'Mark attendance in under 30 seconds via the mobile app.'],
                ['Gradebook & Exams', 'Automated report card generation (CBSE/ICSE/State Board compliant).'],
                ['Lesson Planning', 'Upload homework, assignments, and study materials directly to students.'],
                ['Timetable Management', 'Conflict-free automated scheduling.'],
            ],
            'parents' => [
                ['Mobile App Access', 'Real-time updates on attendance, homework, and circulars.'],
                ['Fee Payment', 'Secure online fee payment with instant receipts.'],
                ['Bus Tracking', 'Live tracking of school transport for safety.'],
                ['Progress Reports', 'View graphical analytics of academic performance over time.'],
            ],
        ]);
        $stmtProd->execute([
            'EduQuare',
            'eduquare',
            'Transform Your School’s Efficiency with EduQuare',
            'Built by NexaQuare, EduQuare is a cloud-based ERP solution that centralizes every aspect of your institution—from admissions to alumni management.',
            'assets/images/eduquare-logo-transparent.png',
            $eduFeatures,
        ]);

        $sgFeatures = json_encode([
            'society_admins' => [
                ['Automated Billing & Collections', 'Single and bulk flat invoice generation with CSV ledger export.'],
                ['Multi-Gate & Staff Control', 'Provision guard accounts, manage multiple gates, and track shift handovers.'],
                ['Resident Onboarding', 'Review pending registrations and maintain verified flat occupant directories.'],
                ['Governance & Facilities', 'Manage clubhouse bookings, polls, notices, complaints, and audit logs.'],
            ],
            'guards' => [
                ['Gatekeeper Terminal', 'Fast visitor logging with Swiggy, Zomato, Amazon, Blinkit, Cab, and Guest tags.'],
                ['Real-Time Decision Popups', 'Instant audio chime feedback on resident approval or denial without page reloads.'],
                ['Emergency SOS Response', 'Audio siren alerts with 1-tap resident calling and multi-stage incident workflow.'],
                ['Vehicle & Handover Logs', 'Track vehicle entry/exit and structured guard shift handovers.'],
            ],
            'residents' => [
                ['1-Tap Gate Call Approvals', 'Loud incoming gate calls that wake the Android app over the lock screen.'],
                ['48-Hour Guest Gate Passes', '6-digit passcodes with automatic expiry and 1-tap WhatsApp sharing.'],
                ['Domestic Help Directory', 'Track verified maids, drivers, and cooks with real-time gate status.'],
                ['Community & Marketplace', 'Intra-society classifieds, lost & found, polls, events, and society handbook.'],
            ],
        ]);
        $stmtProd->execute([
            'SecureGate',
            'securegate',
            'Residential Society & Gate Security Management System',
            'Built by NexaQuare, SecureGate is an enterprise-grade, multi-tenant residential gated community and security terminal platform with Web Push PWA and a native Android App.',
            'assets/images/securegate.png',
            $sgFeatures,
        ]);
        $eduId = (int) $pdo->query("SELECT id FROM products WHERE slug = 'eduquare'")->fetchColumn();

        if ((int) $pdo->query('SELECT COUNT(*) FROM pricing_plans')->fetchColumn() === 0) {
            $insPlan = $pdo->prepare('INSERT INTO pricing_plans (product_id, module_type, name, price, currency, billing_cycle, badge_text, features_json, guarantee_text, is_featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $insPlan->execute([$eduId, 'product', 'Starter Plan', 29.99, '$', '/Year', null, json_encode(['1 Site License', '1 Year Support', '1 Year Updates', 'All Pro Features', '25% Renewal Discount']), '30 Days Money Back Guarantee', 0, 1]);
            $insPlan->execute([$eduId, 'product', 'Professional Plan', 49.99, '$', '/Year', 'Save 44%', json_encode(['3 Sites License', '1 Year Support', '1 Year Updates', 'All Pro Features', '25% Renewal Discount']), '30 Days Money Back Guarantee', 1, 2]);
            $insPlan->execute([$eduId, 'product', 'Business Plan', 199.99, '$', '/Year', null, json_encode(['Unlimited Sites License', '1 Year Support', '1 Year Updates', 'All Pro Features', '25% Renewal Discount']), '30 Days Money Back Guarantee', 0, 3]);

            $insPlan->execute([null, 'service', 'For Starter', 199.00, '£', '/Mo', null, json_encode(['2 Teammates', '7 Day History', '3 Published Versions', '1 Documentation per Version']), null, 0, 1]);
            $insPlan->execute([null, 'service', 'For Big Team', 499.00, '£', '/Mo', 'Popular', json_encode(['Unlimited Teammates', 'Full History', '30 Published Versions', '5 Documentation per Version']), null, 1, 2]);
        }

        // 9. Timeline
        if ((int) $pdo->query('SELECT COUNT(*) FROM timeline_items')->fetchColumn() === 0) {
            $insTl = $pdo->prepare('INSERT INTO timeline_items (date_label, tag, title, description, color_class, sort_order) VALUES (?, ?, ?, ?, ?, ?)');
            $insTl->execute(['January 2026', 'Company Established', 'Born to Build Smart Solutions', 'NexaQuare was established in January 2026, born from a simple idea — to empower businesses with smart, silent technology that strengthens their brand identity.', 'indigo', 1]);
            $insTl->execute(['January 2026', 'Digital Services', 'IT Solution', 'We engineer reliable, scalable, and invisible IT systems that let your brand shine. From infrastructure to innovation, we build the tech that builds your success.', 'amber', 2]);
            $insTl->execute(['January 2026', 'First Digital Product Launch', 'EduQuare', 'NexaQuare introduced EduQuare, an advanced School Management ERP designed to simplify administration, empower educators, and transform digital learning.', 'cyan', 3]);
            $insTl->execute(['January 2026', 'Entering Big Market', 'Product Marketing', 'NexaQuare initiated a strategic marketing campaign to expand business reach, focusing on its intuitive design, automation capabilities, and measurable impact on school management efficiency.', 'emerald', 4]);
        }

        // 10. Team Members & Leadership
        if ((int) $pdo->query('SELECT COUNT(*) FROM team_members')->fetchColumn() === 0) {
            $insTeam = $pdo->prepare('INSERT INTO team_members (name, role_title, bio, photo, is_leadership, quote, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $insTeam->execute(['Mr. Shree Kant Yadav', 'Founder & Director', 'Visionary leader shaping NexaQuare’s future through innovation and strategic foresight.', 'assets/images/Founder.webp', 1, 'Technology should solve problems, not create new ones. I founded NexaQuare with a singular focus: to provide high-performance digital solutions without the bloat and bureaucracy of traditional agencies.', 1]);
            $insTeam->execute(['Mrs Shashi Bala Yadav', 'CEO', 'Architect of seamless, scalable tech solutions that drive our clients’ digital success.', 'assets/images/CEO.webp', 1, 'At NexaQuare, we don\'t just write code; we engineer growth. My promise to you is simple: We build it right the first time.', 2]);
            $insTeam->execute(['Arun Kumar Yadav', 'Software Engineer', 'Transforms ideas into intuitive, high-performing platforms built for real-world impact.', 'assets/images/Arun2.webp', 0, null, 3]);
            $insTeam->execute(['Atul Rai', 'UI/UX & Frontend Engineer', 'Designs digital experiences that feel effortless, elegant, and intelligent.', 'assets/images/Er.Atul-Rai.webp', 0, null, 4]);
            $insTeam->execute(['Fateh Bahadur Singh', 'Delivery & QA Lead', 'Ensures flawless delivery and performance across every NexaQuare solution.', 'assets/images/fb.webp', 0, null, 5]);
            $insTeam->execute(['Nwazish Ali', 'Product Designer', 'Crafts intuitive user interfaces and cohesive design systems for modern web platforms.', 'assets/images/testimonial-2.webp', 0, null, 6]);
        }

        // 11. Testimonials
        if ((int) $pdo->query('SELECT COUNT(*) FROM testimonials')->fetchColumn() === 0) {
            $insTest = $pdo->prepare('INSERT INTO testimonials (author_name, author_role, headline, quote, avatar, sort_order) VALUES (?, ?, ?, ?, ?, ?)');
            $insTest->execute(['Ellen Doe', 'Sony CEO', 'Awesome Theme', 'Reliable white-label delivery and clean architecture that integrated seamlessly with our internal workflows.', 'assets/images/testimonial-1.webp', 1]);
            $insTest->execute(['Mark Wilson', 'Apple Manager', 'Easy To Use', 'Fast turnaround times and clear technical communication from discovery through launch.', 'assets/images/testimonial-2.webp', 2]);
            $insTest->execute(['Nina Jones', 'Tesla CMO', 'Simply The Best', 'Their silent partner model helped us scale client deliveries without expanding overhead.', 'assets/images/testimonial-3.webp', 3]);
            $insTest->execute(['Bob Smith', 'Director', 'Creative', 'Solid code quality, responsive support, and thoughtful attention to user experience.', 'assets/images/testimonial-4.webp', 4]);
        }

        // 12. FAQs
        if ((int) $pdo->query('SELECT COUNT(*) FROM faqs')->fetchColumn() === 0) {
            $insFaq = $pdo->prepare('INSERT INTO faqs (question, answer, category, sort_order) VALUES (?, ?, ?, ?)');
            $faqs = [
                ['What does NexaQuare do?', 'NexaQuare builds scalable, white-label IT solutions and digital platforms that help businesses deliver technology under their own brand. We design, develop, and maintain software that’s reliable, efficient, and future-ready.', 'General', 1],
                ['What is a white-label IT solution?', 'A white-label solution is a product or service developed by NexaQuare that you can brand as your own. You get full functionality, scalability, and ongoing support — while your customers see only your brand.', 'White-Label', 2],
                ['What industries do you serve?', 'We work with startups, enterprises, and service providers across multiple sectors — including education, SaaS, logistics, and digital services.', 'General', 3],
                ['Do you provide custom software development?', 'Yes. We build custom applications tailored to your specific business requirements, ensuring performance, security, and seamless integration with your existing systems.', 'Engineering', 4],
                ['Can NexaQuare integrate with our existing systems?', 'Absolutely. Our solutions are built to be modular and API-friendly, meaning they can easily connect with your current platforms or third-party tools.', 'Engineering', 5],
                ['How does NexaQuare ensure data security?', 'We follow enterprise-grade security practices, including encrypted data transmission, access control, and continuous monitoring.', 'Security', 6],
                ['How do we get started with NexaQuare?', 'Simply reach out to our team with your project goals. We’ll evaluate your needs, design the right solution, and guide you from concept to deployment.', 'General', 7],
            ];
            foreach ($faqs as $fq) {
                $insFaq->execute($fq);
            }
        }

        // 13. Blogs
        $adminId = (int) $pdo->query("SELECT id FROM users WHERE email = 'admin@nexaquare.com'")->fetchColumn();
        $stmtBlog = $pdo->prepare('INSERT IGNORE INTO blog_posts (author_id, title, slug, category, excerpt, content, featured_image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmtBlog->execute([
            $adminId,
            'Why Agencies Choose Silent Technical Partners',
            'why-agencies-choose-silent-partners',
            'White-Label IT',
            'How white-label engineering lets digital agencies scale delivery without adding full-time overhead.',
            "Digital agencies often face a difficult growth bottleneck: winning larger enterprise or custom software projects without inflating fixed payroll costs.\n\n## The Silent Partner Advantage\n\nWhite-label technical partnerships allow agencies to accept complex web, SaaS, and infrastructure engagements with confidence while maintaining 100% brand ownership.\n\n- Predictable delivery timelines with dedicated engineering pods\n- Zero recruitment lag or bench-cost overhead during quiet quarters\n- Clean, documented codebases built to your agency's standards\n\n## Scaling Without Compromise\n\nAt NexaQuare, our teams operate invisibly behind your brand. From architecture and UI engineering to QA and deployment, your clients experience seamless execution while you focus on strategy and relationships.",
            'assets/images/wireframe-img-1-e1708013680578.webp',
            'published',
        ]);
        $stmtBlog->execute([
            $adminId,
            'Digitizing School Operations with EduQuare',
            'digitizing-school-operations-eduquare',
            'EduQuare ERP',
            'From paperless admissions to real-time parent updates, see how cloud ERPs transform institutions.',
            "Educational institutions manage dozens of disconnected workflows every day—admissions, attendance, fee collection, timetables, payroll, and parent communication. When these live in spreadsheets and paper registers, administrative staff spend hours reconciling data.\n\n## Unified Cloud-Native Operations\n\nEduQuare unifies admissions, attendance, fee invoicing, payroll, and parent communication into a single cloud-native platform built by NexaQuare.\n\n- Paperless student onboarding and centralized academic records\n- Automated fee invoicing, receipts, and overdue reminders\n- Instant parent notifications for attendance, circulars, and exam results\n- Role-based dashboards for principals, teachers, accountants, and parents\n\n## Built for Growth & Reliability\n\nWhether managing a single campus or a multi-branch school group, EduQuare scales effortlessly with secure cloud backups, mobile-friendly access, and dedicated onboarding support.",
            'assets/images/eduquare-1024x559.webp',
            'published',
        ]);
        $stmtBlog->execute([
            $adminId,
            'Building Lightweight, High-Speed Web Platforms',
            'building-lightweight-web-platforms',
            'Engineering',
            'Why clean semantic HTML, modular PHP, and zero-bloat JavaScript outperform heavy page builders.',
            "Modern websites are frequently slowed down by bloated page builders, dozens of third-party scripts, and oversized CSS frameworks. That extra weight hurts Core Web Vitals, search rankings, and mobile conversions.\n\n## Why Lean Architecture Wins\n\nLean architecture cuts page weight by over 90%, improves Core Web Vitals, and keeps hosting costs predictable on standard shared or cloud hosting.\n\n- Semantic HTML5 for accessibility, SEO, and AI search readability\n- Modular PHP MVC with minimal dependencies and fast server rendering\n- Vanilla JavaScript with zero unnecessary runtime overhead\n\n## Long-Term Maintainability\n\nWhen every line of code has a clear purpose, teams ship features faster, security audits are simpler, and users enjoy instant page loads across every device.",
            'assets/images/image-6-1536.webp',
            'published',
        ]);

        // 14. Customers
        if ((int) $pdo->query('SELECT COUNT(*) FROM customers')->fetchColumn() === 0) {
            $insCust = $pdo->prepare('INSERT INTO customers (name, logo, sort_order) VALUES (?, ?, ?)');
            $custs = [
                ['Partner 3', 'assets/images/company-3.webp', 1],
                ['Partner 4', 'assets/images/company-4.webp', 2],
                ['Partner 5', 'assets/images/company-5.webp', 3],
                ['Partner 6', 'assets/images/company-6-1024x260.webp', 4],
                ['Partner 7', 'assets/images/company-7.webp', 5],
                ['Partner 8', 'assets/images/company-8.webp', 6],
                ['Partner 9', 'assets/images/company-9.webp', 7],
                ['Partner 10', 'assets/images/company-10.webp', 8],
            ];
            foreach ($custs as $c) {
                $insCust->execute($c);
            }
        }

        $pdo->commit();
        echo "Seed completed successfully.\n";
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
