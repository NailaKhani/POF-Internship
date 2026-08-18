<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    // Home Page
    public function home()
    {
        $data = [
            'title' => 'Welcome to POFIT',
            'greeting' => 'Pakistan Ordnance Factories',
            'subtitle' => 'IT Department - Software Development Internship 2026',
            'features' => [
                ['icon' => '🚀', 'title' => 'Laravel', 'desc' => 'Modern PHP framework for building robust web apps.'],
                ['icon' => '🛡️', 'title' => 'Secure', 'desc' => 'Built with security best practices from the ground up.'],
                ['icon' => '⚡', 'title' => 'Fast', 'desc' => 'Optimized for performance and quick development.'],
            ]
        ];
        return view('home', $data);
    }

    // About Page
    public function about()
    {
        $data = [
            'title' => 'About This Project',
            'intern' => [
                'name'       => 'Naila Bibi',
                'role'       => 'Software Development Intern',
                'department' => 'POFIT',
                'duration'   => '6 Weeks (10-Aug-2026 to 21-Sep-2026)',
                'skills'     => ['PHP', 'Laravel', 'MySQL', 'HTML/CSS', 'JavaScript', 'React.js'],
            ],
            'schedule' => [
                'Week 1' => 'PHP & Laravel Fundamentals',
                'Week 2' => 'Database & CRUD Operations',
                'Week 3' => 'Intermediate Laravel',
                'Week 4' => 'REST API Development',
            ]
        ];
        return view('about', $data);
    }

    // Contact Page
    public function contact()
    {
        $data = [
            'title'   => 'Contact',
            'address' => 'POF, Wah Cantt, Punjab, Pakistan',
            'dept'    => 'IT Department (POFIT)',
            'email'   => 'pofit@pof.gov.pk',
            'phone'   => '+92-051-9314XXX',
        ];
        return view('contact', $data);
    }
}
