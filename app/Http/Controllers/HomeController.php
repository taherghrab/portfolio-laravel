<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        $skills = [
    'Certifications' => [
        'CDOSS Big Data Analytics',
        'CDOSS Big Data in Hadoop',
    ],

    'Data Analysis & BI' => [
        'SQL (PostgreSQL, PL/SQL, SQL Server)',
        'Power BI',
        'SSMS & Excel',
        'ETL with SSIS',
    ],

    'Programming & Development' => [
        'Python (Pandas, NumPy, Matplotlib)',
        'PHP, Java, C#',
        'HTML, CSS, JavaScript',
    ],
];


        $projects = [
    [
        'id' => 1,
        'title' => 'Business Intelligence Dashboard – Sales Analysis',
        'image' => 'images/bi.png',
        'description' => 'A Business Intelligence project involving ETL, a multidimensional data warehouse, and interactive dashboards to analyze total sales, monthly trends, top 5 clients, payment methods, and sales by product.',
        'technologies' => 'Data Warehouse ETL SQL-Server',
        'date' => '2026-01'
    ],
    [
        'id' => 2,
        'title' => 'Event Planner – Web Application',
        'image' => 'images/event.png',
        'description' => 'A web application that allows users to browse and register for events, while administrators can create, manage, and organize events and categories. The system handles user registrations, available seats, and event status (active or archived) with role-based access control.',
        'technologies' => 'Laravel MySQL XAMPP Blade',
        'date' => '2026-01'
    ],
];


        return view('pages.home', compact('skills', 'projects'));
    }
}
