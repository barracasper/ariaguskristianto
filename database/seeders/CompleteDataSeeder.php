<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\About;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Certification;
use App\Models\SocialMedia;
use App\Models\Portfolio;
use App\Models\Contact;

class CompleteDataSeeder extends Seeder
{
    public function run()
    {
        // 1. About
        About::updateOrCreate(
            ['email' => 'ariaguskristianto@gmail.com'],
            [
                'full_name' => 'Ari Agus Kristianto',
                'job_title' => 'Senior IT Support Specialist',
                'description' => 'IT Support Specialist with extensive hands-on experience in system troubleshooting, network configuration, and IT infrastructure deployment. Proficient in managing MikroTik environments, including advanced routing and network services such as NAT, DHCP, DNS, VLAN, and PPPoE.
Strong background in supporting Windows, macOS, and Microsoft 365 environments, ensuring smooth day-to-day operations for end users. Experienced in diagnosing and resolving hardware and software issues across desktops, laptops, and peripherals.
Demonstrated expertise in implementing structured cabling systems (Cat6 & fiber optic), setting up LAN/WiFi networks, and deploying surveillance systems (DVR/NVR) for security and monitoring purposes.
Adept at providing both remote and on-site technical support, delivering clear guidance to non-technical users and ensuring high levels of user satisfaction. Known for a proactive approach, fast problem-solving skills, and maintaining system stability, performance, and reliability.',
                'phone' => '+62 811 8850 565',
                'address' => 'Jakarta, Indonesia',
                'profile_image' => null,
                'cv_file' => null,
            ]
        );
        
        // 2. Educations
        $educations = [
            [
                'degree' => 'Bachelor of Computer Science',
                'institution' => 'BINUS University',
                'start_year' => 2003,
                'end_year' => 2008,
                'description' => 'Specialized in Network Security and Cloud Computing. Thesis on "Advanced Network Security Protocols". GPA: 3.9/4.0'
            ],
            [
                'degree' => 'Bachelor of Information Technology',
                'institution' => 'Institute of Technology',
                'start_year' => 2003,
                'end_year' => 2008,
                'description' => 'Major in Computer Networks and System Administration. Graduated with honors. GPA: 3.8/4.0'
            ],
            [
                'degree' => 'CCNA Certification',
                'institution' => 'Cisco Networking Academy',
                'start_year' => 2017,
                'end_year' => 2017,
                'description' => 'Cisco Certified Network Associate - Routing and Switching'
            ],
        ];
        
        foreach ($educations as $edu) {
            Education::updateOrCreate(
                ['degree' => $edu['degree'], 'institution' => $edu['institution']],
                $edu
            );
        }
        
        // 3. Experiences
        $experiences = [
            [
                'position' => 'Senior IT Support Specialist',
                'company' => 'Tech Solutions Inc.',
                'start_date' => '2021-01-01',
                'end_date' => null,
                'description' => '• Leading a team of 5 IT support specialists
• Managing network infrastructure for 500+ users
• Implementing cybersecurity measures and protocols
• Providing technical support and troubleshooting
• Maintaining 99.9% uptime for all systems'
            ],
            [
                'position' => 'Network Administrator',
                'company' => 'Global Systems Ltd.',
                'start_date' => '2018-06-01',
                'end_date' => '2020-12-31',
                'description' => '• Managed network infrastructure for 200+ employees
• Configured and maintained firewalls and security systems
• Implemented cloud backup solutions
• Reduced network downtime by 40%
• Provided training to junior IT staff'
            ],
            [
                'position' => 'IT Support Engineer',
                'company' => 'Digital Services Co.',
                'start_date' => '2016-07-01',
                'end_date' => '2018-05-31',
                'description' => '• Provided hardware and software support to 150+ users
• Managed ticketing system with 95% satisfaction rate
• Maintained IT assets inventory
• Assisted in network upgrades and migrations'
            ],
        ];
        
        foreach ($experiences as $exp) {
            Experience::updateOrCreate(
                ['position' => $exp['position'], 'company' => $exp['company']],
                $exp
            );
        }
        
        // 4. Skills
        $skills = [
            ['name' => 'Network Administration', 'percentage' => 95, 'icon' => 'fas fa-network-wired', 'category' => 'Technical'],
            ['name' => 'Cybersecurity', 'percentage' => 90, 'icon' => 'fas fa-shield-alt', 'category' => 'Technical'],
            ['name' => 'Cloud Computing (AWS/Azure)', 'percentage' => 88, 'icon' => 'fas fa-cloud', 'category' => 'Technical'],
            ['name' => 'Windows Server', 'percentage' => 92, 'icon' => 'fab fa-windows', 'category' => 'Technical'],
            ['name' => 'Linux/Unix', 'percentage' => 85, 'icon' => 'fab fa-linux', 'category' => 'Technical'],
            ['name' => 'Database Management', 'percentage' => 82, 'icon' => 'fas fa-database', 'category' => 'Technical'],
            ['name' => 'Python Scripting', 'percentage' => 78, 'icon' => 'fab fa-python', 'category' => 'Technical'],
            ['name' => 'Virtualization (VMware)', 'percentage' => 86, 'icon' => 'fas fa-server', 'category' => 'Technical'],
            ['name' => 'ITIL Framework', 'percentage' => 85, 'icon' => 'fas fa-tasks', 'category' => 'Certification'],
            ['name' => 'Project Management', 'percentage' => 80, 'icon' => 'fas fa-project-diagram', 'category' => 'Soft Skill'],
            ['name' => 'Problem Solving', 'percentage' => 95, 'icon' => 'fas fa-brain', 'category' => 'Soft Skill'],
            ['name' => 'Communication', 'percentage' => 90, 'icon' => 'fas fa-comments', 'category' => 'Soft Skill'],
        ];
        
        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['name' => $skill['name']],
                $skill
            );
        }
        
        // 5. Certifications
        $certifications = [
            [
                'title' => 'Cisco Certified Network Professional (CCNP)',
                'issuer' => 'Cisco',
                'issued_date' => '2023-03-15',
                'credential_id' => 'CSCO-789012'
            ],
            [
                'title' => 'Cisco Certified Network Associate (CCNA)',
                'issuer' => 'Cisco',
                'issued_date' => '2022-03-15',
                'credential_id' => 'CSCO-123456'
            ],
            [
                'title' => 'CompTIA Security+',
                'issuer' => 'CompTIA',
                'issued_date' => '2021-08-20',
                'credential_id' => 'COMP-789012'
            ],
            [
                'title' => 'Microsoft Certified: Azure Administrator',
                'issuer' => 'Microsoft',
                'issued_date' => '2023-01-10',
                'credential_id' => 'MS-345678'
            ],
            [
                'title' => 'ITIL Foundation Certification',
                'issuer' => 'AXELOS',
                'issued_date' => '2020-06-15',
                'credential_id' => 'ITIL-567890'
            ],
            [
                'title' => 'Certified Ethical Hacker (CEH)',
                'issuer' => 'EC-Council',
                'issued_date' => '2022-11-20',
                'credential_id' => 'CEH-901234'
            ],
        ];
        
        foreach ($certifications as $cert) {
            Certification::updateOrCreate(
                ['title' => $cert['title']],
                $cert
            );
        }
        
        // 6. Social Media
        $socialMedia = [
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/in/ariaguskristianto', 'icon_class' => 'fab fa-linkedin-in'],
            ['platform' => 'GitHub', 'url' => 'https://github.com/ariaguskristianto', 'icon_class' => 'fab fa-github'],
            ['platform' => 'Twitter', 'url' => 'https://twitter.com/ariaguskristianto', 'icon_class' => 'fab fa-twitter'],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com/ariaguskristianto', 'icon_class' => 'fab fa-instagram'],
            ['platform' => 'Facebook', 'url' => 'https://facebook.com/ariaguskristianto', 'icon_class' => 'fab fa-facebook-f'],
        ];
        
        foreach ($socialMedia as $social) {
            SocialMedia::updateOrCreate(
                ['platform' => $social['platform']],
                $social
            );
        }
        
        $this->command->info('All data seeded successfully!');
        $this->command->info('About page is now complete with sample data.');
    }
}