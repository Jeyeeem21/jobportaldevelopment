<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [

            /*
            |--------------------------------------------------------------------------
            | SOFTWARE DEVELOPMENT / PROGRAMMING
            |--------------------------------------------------------------------------
            */
            'PHP',
            'Laravel',
            'CodeIgniter',
            'Symfony',
            'JavaScript',
            'TypeScript',
            'Node.js',
            'Express.js',
            'NestJS',
            'Python',
            'Django',
            'Flask',
            'FastAPI',
            'Java',
            'Spring Boot',
            'Kotlin',
            'C',
            'C++',
            'C#',
            '.NET',
            'ASP.NET',
            'Ruby',
            'Ruby on Rails',
            'Go',
            'Rust',
            'Scala',
            'Swift',
            'Objective-C',
            'Dart',
            'Visual Basic',
            'Shell Scripting',
            'Bash',
            'PowerShell',

            /*
            |--------------------------------------------------------------------------
            | FRONTEND DEVELOPMENT
            |--------------------------------------------------------------------------
            */
            'HTML',
            'HTML5',
            'CSS',
            'CSS3',
            'Sass',
            'SCSS',
            'Bootstrap',
            'Tailwind CSS',
            'React',
            'React.js',
            'Next.js',
            'Vue.js',
            'Nuxt.js',
            'Angular',
            'Svelte',
            'jQuery',
            'Alpine.js',
            'Redux',
            'Zustand',
            'Material UI',
            'Ant Design',
            'Responsive Web Design',
            'Cross-Browser Compatibility',
            'Web Accessibility',
            'Progressive Web Apps',

            /*
            |--------------------------------------------------------------------------
            | MOBILE DEVELOPMENT
            |--------------------------------------------------------------------------
            */
            'React Native',
            'Expo',
            'Flutter',
            'Android Development',
            'iOS Development',
            'Android Studio',
            'Xcode',
            'Jetpack Compose',
            'SwiftUI',
            'Firebase',
            'Mobile UI Development',
            'Mobile App Testing',
            'Push Notifications',
            'App Store Deployment',
            'Google Play Deployment',

            /*
            |--------------------------------------------------------------------------
            | DATABASE
            |--------------------------------------------------------------------------
            */
            'MySQL',
            'MariaDB',
            'PostgreSQL',
            'Microsoft SQL Server',
            'Oracle Database',
            'SQLite',
            'MongoDB',
            'Redis',
            'Firebase Firestore',
            'DynamoDB',
            'Cassandra',
            'Elasticsearch',
            'Database Design',
            'Database Administration',
            'Database Optimization',
            'Query Optimization',
            'SQL',
            'Stored Procedures',
            'Database Migration',
            'Data Modeling',

            /*
            |--------------------------------------------------------------------------
            | API / BACKEND
            |--------------------------------------------------------------------------
            */
            'REST API',
            'RESTful API Development',
            'GraphQL',
            'SOAP',
            'WebSockets',
            'OAuth',
            'OAuth 2.0',
            'JWT',
            'API Integration',
            'API Design',
            'Microservices',
            'Server-Side Development',
            'Authentication',
            'Authorization',

            /*
            |--------------------------------------------------------------------------
            | DEVOPS / CLOUD
            |--------------------------------------------------------------------------
            */
            'Git',
            'GitHub',
            'GitLab',
            'Bitbucket',
            'Docker',
            'Docker Compose',
            'Kubernetes',
            'Jenkins',
            'GitHub Actions',
            'GitLab CI/CD',
            'CI/CD',
            'AWS',
            'Microsoft Azure',
            'Google Cloud Platform',
            'DigitalOcean',
            'Cloudflare',
            'Linux',
            'Ubuntu',
            'CentOS',
            'Debian',
            'Nginx',
            'Apache',
            'IIS',
            'Terraform',
            'Ansible',
            'VPS Management',
            'Server Administration',
            'Cloud Computing',
            'Cloud Architecture',
            'System Monitoring',
            'Load Balancing',

            /*
            |--------------------------------------------------------------------------
            | NETWORKING
            |--------------------------------------------------------------------------
            */
            'Computer Networking',
            'Network Administration',
            'Network Security',
            'TCP/IP',
            'DNS',
            'DHCP',
            'VPN',
            'LAN',
            'WAN',
            'VLAN',
            'Firewall Configuration',
            'Cisco Networking',
            'MikroTik',
            'Routing',
            'Switching',
            'Network Troubleshooting',
            'Wireless Networking',

            /*
            |--------------------------------------------------------------------------
            | CYBERSECURITY
            |--------------------------------------------------------------------------
            */
            'Cybersecurity',
            'Information Security',
            'Application Security',
            'Web Security',
            'Penetration Testing',
            'Vulnerability Assessment',
            'Ethical Hacking',
            'Security Auditing',
            'Incident Response',
            'Threat Analysis',
            'SIEM',
            'Identity and Access Management',
            'Data Privacy',
            'Security Compliance',

            /*
            |--------------------------------------------------------------------------
            | DATA / AI
            |--------------------------------------------------------------------------
            */
            'Data Analysis',
            'Data Analytics',
            'Data Science',
            'Machine Learning',
            'Deep Learning',
            'Artificial Intelligence',
            'Generative AI',
            'Natural Language Processing',
            'Computer Vision',
            'Large Language Models',
            'Prompt Engineering',
            'OpenAI API',
            'TensorFlow',
            'PyTorch',
            'Scikit-learn',
            'Pandas',
            'NumPy',
            'Matplotlib',
            'Jupyter Notebook',
            'Data Mining',
            'Data Cleaning',
            'Data Visualization',
            'Big Data',
            'ETL',
            'Data Warehousing',

            /*
            |--------------------------------------------------------------------------
            | BUSINESS INTELLIGENCE
            |--------------------------------------------------------------------------
            */
            'Microsoft Power BI',
            'Tableau',
            'Looker',
            'Google Analytics',
            'Google Looker Studio',
            'Business Intelligence',
            'Dashboard Development',
            'Reporting',
            'KPI Analysis',

            /*
            |--------------------------------------------------------------------------
            | QA / SOFTWARE TESTING
            |--------------------------------------------------------------------------
            */
            'Quality Assurance',
            'Software Testing',
            'Manual Testing',
            'Automation Testing',
            'Unit Testing',
            'Integration Testing',
            'Regression Testing',
            'Performance Testing',
            'Load Testing',
            'API Testing',
            'Selenium',
            'Cypress',
            'Playwright',
            'Postman',
            'PHPUnit',
            'Jest',
            'Test Case Development',
            'Bug Tracking',

            /*
            |--------------------------------------------------------------------------
            | UI / UX / GRAPHIC DESIGN
            |--------------------------------------------------------------------------
            */
            'UI Design',
            'UX Design',
            'UI/UX Design',
            'Web Design',
            'Graphic Design',
            'Figma',
            'Adobe Photoshop',
            'Adobe Illustrator',
            'Adobe XD',
            'Canva',
            'Sketch',
            'Wireframing',
            'Prototyping',
            'User Research',
            'Design Systems',
            'Typography',
            'Branding',
            'Logo Design',
            'Layout Design',

            /*
            |--------------------------------------------------------------------------
            | VIDEO / MULTIMEDIA
            |--------------------------------------------------------------------------
            */
            'Video Editing',
            'Adobe Premiere Pro',
            'Adobe After Effects',
            'DaVinci Resolve',
            'Final Cut Pro',
            'Motion Graphics',
            'Animation',
            '2D Animation',
            '3D Animation',
            'Blender',
            '3D Modeling',
            'Photography',
            'Photo Editing',
            'Audio Editing',
            'Podcast Editing',

            /*
            |--------------------------------------------------------------------------
            | PROJECT / PRODUCT MANAGEMENT
            |--------------------------------------------------------------------------
            */
            'Project Management',
            'Product Management',
            'Agile',
            'Scrum',
            'Kanban',
            'Waterfall',
            'Jira',
            'Trello',
            'Asana',
            'Monday.com',
            'ClickUp',
            'Notion',
            'Sprint Planning',
            'Requirements Analysis',
            'Risk Management',
            'Stakeholder Management',
            'Resource Planning',

            /*
            |--------------------------------------------------------------------------
            | OFFICE / ADMINISTRATIVE
            |--------------------------------------------------------------------------
            */
            'Microsoft Office',
            'Microsoft Word',
            'Microsoft Excel',
            'Microsoft PowerPoint',
            'Microsoft Outlook',
            'Google Workspace',
            'Google Docs',
            'Google Sheets',
            'Google Slides',
            'Data Entry',
            'Typing',
            'Document Management',
            'Records Management',
            'File Management',
            'Email Management',
            'Calendar Management',
            'Appointment Scheduling',
            'Administrative Support',
            'Office Administration',
            'Virtual Assistance',

            /*
            |--------------------------------------------------------------------------
            | ADVANCED EXCEL
            |--------------------------------------------------------------------------
            */
            'Advanced Excel',
            'Excel Formulas',
            'Pivot Tables',
            'VLOOKUP',
            'XLOOKUP',
            'Excel Charts',
            'Excel Macros',
            'VBA',
            'Spreadsheet Management',

            /*
            |--------------------------------------------------------------------------
            | ACCOUNTING / FINANCE
            |--------------------------------------------------------------------------
            */
            'Accounting',
            'Bookkeeping',
            'Financial Accounting',
            'Management Accounting',
            'Financial Analysis',
            'Financial Reporting',
            'Budgeting',
            'Forecasting',
            'Payroll Processing',
            'Accounts Payable',
            'Accounts Receivable',
            'Bank Reconciliation',
            'General Ledger',
            'Tax Preparation',
            'Auditing',
            'Cost Accounting',
            'QuickBooks',
            'Xero',
            'SAP',
            'Oracle ERP',

            /*
            |--------------------------------------------------------------------------
            | HUMAN RESOURCES
            |--------------------------------------------------------------------------
            */
            'Human Resources',
            'Recruitment',
            'Talent Acquisition',
            'Employee Relations',
            'Employee Engagement',
            'Performance Management',
            'Compensation and Benefits',
            'Payroll Administration',
            'HRIS',
            'Training and Development',
            'Onboarding',
            'Interviewing',
            'Resume Screening',
            'Workforce Planning',
            'Labor Relations',

            /*
            |--------------------------------------------------------------------------
            | SALES
            |--------------------------------------------------------------------------
            */
            'Sales',
            'B2B Sales',
            'B2C Sales',
            'Inside Sales',
            'Outside Sales',
            'Retail Sales',
            'Lead Generation',
            'Prospecting',
            'Cold Calling',
            'Sales Negotiation',
            'Account Management',
            'Business Development',
            'Sales Strategy',
            'CRM',
            'Salesforce',
            'HubSpot',
            'Closing Sales',

            /*
            |--------------------------------------------------------------------------
            | MARKETING
            |--------------------------------------------------------------------------
            */
            'Marketing',
            'Digital Marketing',
            'Social Media Marketing',
            'Content Marketing',
            'Email Marketing',
            'SEO',
            'SEM',
            'Google Ads',
            'Facebook Ads',
            'Meta Ads',
            'TikTok Marketing',
            'Affiliate Marketing',
            'Influencer Marketing',
            'Marketing Strategy',
            'Market Research',
            'Brand Management',
            'Copywriting',
            'Content Writing',
            'Blog Writing',
            'Keyword Research',

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER SERVICE / BPO
            |--------------------------------------------------------------------------
            */
            'Customer Service',
            'Customer Support',
            'Technical Support',
            'Help Desk Support',
            'Call Center',
            'Inbound Calls',
            'Outbound Calls',
            'Chat Support',
            'Email Support',
            'Phone Support',
            'Ticket Management',
            'Zendesk',
            'Freshdesk',
            'Customer Relationship Management',
            'Complaint Resolution',
            'Customer Retention',

            /*
            |--------------------------------------------------------------------------
            | EDUCATION
            |--------------------------------------------------------------------------
            */
            'Teaching',
            'Online Teaching',
            'Classroom Management',
            'Lesson Planning',
            'Curriculum Development',
            'Student Assessment',
            'Educational Technology',
            'Learning Management Systems',
            'Moodle',
            'Google Classroom',
            'Instructional Design',
            'Training Facilitation',
            'Tutoring',

            /*
            |--------------------------------------------------------------------------
            | HEALTHCARE
            |--------------------------------------------------------------------------
            */
            'Patient Care',
            'Nursing',
            'First Aid',
            'Basic Life Support',
            'Medical Terminology',
            'Medical Records',
            'Medical Coding',
            'Medical Billing',
            'Healthcare Administration',
            'Patient Assessment',
            'Vital Signs Monitoring',
            'Medication Administration',
            'Infection Control',

            /*
            |--------------------------------------------------------------------------
            | ENGINEERING
            |--------------------------------------------------------------------------
            */
            'Civil Engineering',
            'Mechanical Engineering',
            'Electrical Engineering',
            'Electronics Engineering',
            'Computer Engineering',
            'Industrial Engineering',
            'Structural Engineering',
            'AutoCAD',
            'SketchUp',
            'SolidWorks',
            'Revit',
            'MATLAB',
            'Engineering Drawing',
            'Technical Drawing',
            'CAD',
            'Project Estimation',
            'Quantity Surveying',

            /*
            |--------------------------------------------------------------------------
            | CONSTRUCTION / SKILLED TRADES
            |--------------------------------------------------------------------------
            */
            'Construction',
            'Carpentry',
            'Masonry',
            'Plumbing',
            'Electrical Installation',
            'Welding',
            'Painting',
            'Tile Setting',
            'HVAC',
            'Equipment Maintenance',
            'Machine Operation',
            'Preventive Maintenance',
            'Building Maintenance',
            'Safety Management',

            /*
            |--------------------------------------------------------------------------
            | MANUFACTURING
            |--------------------------------------------------------------------------
            */
            'Manufacturing',
            'Production Management',
            'Production Planning',
            'Quality Control',
            'Quality Management',
            'Lean Manufacturing',
            'Six Sigma',
            '5S',
            'Inventory Management',
            'Warehouse Management',
            'Machine Maintenance',
            'CNC Operation',
            'Assembly',

            /*
            |--------------------------------------------------------------------------
            | LOGISTICS / SUPPLY CHAIN
            |--------------------------------------------------------------------------
            */
            'Logistics',
            'Supply Chain Management',
            'Procurement',
            'Purchasing',
            'Inventory Control',
            'Warehouse Operations',
            'Shipping',
            'Receiving',
            'Dispatching',
            'Fleet Management',
            'Route Planning',
            'Demand Planning',
            'Vendor Management',

            /*
            |--------------------------------------------------------------------------
            | HOSPITALITY / TOURISM
            |--------------------------------------------------------------------------
            */
            'Hospitality Management',
            'Hotel Operations',
            'Front Office Operations',
            'Housekeeping',
            'Food and Beverage Service',
            'Food Preparation',
            'Cooking',
            'Baking',
            'Bartending',
            'Restaurant Management',
            'Guest Relations',
            'Reservation Management',
            'Event Management',
            'Tourism Management',

            /*
            |--------------------------------------------------------------------------
            | RETAIL
            |--------------------------------------------------------------------------
            */
            'Retail Management',
            'Cashiering',
            'POS Systems',
            'Merchandising',
            'Stock Management',
            'Visual Merchandising',
            'Store Operations',
            'Product Knowledge',

            /*
            |--------------------------------------------------------------------------
            | LEGAL
            |--------------------------------------------------------------------------
            */
            'Legal Research',
            'Legal Writing',
            'Contract Management',
            'Contract Drafting',
            'Compliance',
            'Document Review',
            'Case Management',
            'Legal Administration',

            /*
            |--------------------------------------------------------------------------
            | REAL ESTATE
            |--------------------------------------------------------------------------
            */
            'Real Estate Sales',
            'Property Management',
            'Property Marketing',
            'Property Valuation',
            'Real Estate Negotiation',
            'Leasing',
            'Tenant Relations',

            /*
            |--------------------------------------------------------------------------
            | E-COMMERCE
            |--------------------------------------------------------------------------
            */
            'E-commerce',
            'Shopify',
            'WooCommerce',
            'WordPress',
            'Elementor',
            'Amazon Seller Central',
            'Product Listing',
            'Order Management',
            'Marketplace Management',
            'Online Store Management',

            /*
            |--------------------------------------------------------------------------
            | COMMUNICATION / SOFT SKILLS
            |--------------------------------------------------------------------------
            */
            'Communication Skills',
            'Written Communication',
            'Verbal Communication',
            'English Communication',
            'Business Communication',
            'Presentation Skills',
            'Public Speaking',
            'Active Listening',
            'Interpersonal Skills',
            'Negotiation',
            'Conflict Resolution',
            'Teamwork',
            'Collaboration',
            'Leadership',
            'People Management',
            'Coaching',
            'Mentoring',

            /*
            |--------------------------------------------------------------------------
            | PROFESSIONAL SKILLS
            |--------------------------------------------------------------------------
            */
            'Problem Solving',
            'Critical Thinking',
            'Analytical Thinking',
            'Decision Making',
            'Strategic Thinking',
            'Creative Thinking',
            'Attention to Detail',
            'Time Management',
            'Organization Skills',
            'Multitasking',
            'Adaptability',
            'Flexibility',
            'Self-Motivation',
            'Work Ethic',
            'Professionalism',
            'Stress Management',

            /*
            |--------------------------------------------------------------------------
            | RESEARCH
            |--------------------------------------------------------------------------
            */
            'Research',
            'Internet Research',
            'Academic Research',
            'Market Research',
            'Data Collection',
            'Survey Design',
            'Statistical Analysis',
            'Technical Writing',
            'Report Writing',

            /*
            |--------------------------------------------------------------------------
            | LANGUAGE
            |--------------------------------------------------------------------------
            */
            'English',
            'Filipino',
            'Tagalog',
            'Cebuano',
            'Japanese',
            'Korean',
            'Mandarin Chinese',
            'Spanish',
            'French',
            'German',
            'Arabic',

            /*
            |--------------------------------------------------------------------------
            | OTHER DIGITAL SKILLS
            |--------------------------------------------------------------------------
            */
            'Computer Literacy',
            'Internet Literacy',
            'Email Communication',
            'Online Collaboration',
            'Remote Work',
            'Troubleshooting',
            'Technical Documentation',
            'System Documentation',
            'Process Documentation',
        ];

        /*
        |--------------------------------------------------------------------------
        | Remove duplicates
        |--------------------------------------------------------------------------
        */
        $skills = array_values(
            array_unique($skills)
        );

        /*
        |--------------------------------------------------------------------------
        | Insert / Update
        |--------------------------------------------------------------------------
        */
        foreach ($skills as $index => $skillName) {

            Skill::updateOrCreate(
                [
                    'slug' => Str::slug($skillName),
                ],
                [
                    'name' => $skillName,
                    'is_active' => true,
                ]
            );
        }
    }
}