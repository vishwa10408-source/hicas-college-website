<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

/**
 * The home page.
 *
 * The controller gathers the content; the view (pages/home.blade.php) only displays it.
 *
 * TEMPORARY: the lists below are the content that was hard-coded in the old home page.
 * In Module 4 each private method is replaced by a database query
 * (e.g. Event::upcoming()->take(2)->get()), and the view does not need to change.
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'announcements' => $this->announcements(),
            'programs' => $this->programs(),
            'events' => $this->events(),
            'placementServices' => $this->placementServices(),
            'recruiters' => $this->recruiters(),
            'galleryItems' => $this->galleryItems(),
            'faqs' => $this->faqs(),
        ]);
    }

    private function announcements(): array
    {
        return [
            ['title' => 'Aarohan 2026 registration now open', 'tag' => 'Events', 'date' => Carbon::parse('2026-03-02'),
                'summary' => 'Students can register for performances and competitions until March 10.'],
            ['title' => 'Internal assessment schedule released', 'tag' => 'Academics', 'date' => Carbon::parse('2026-02-21'),
                'summary' => 'Department-wise exam timetables are available on the academic portal.'],
            ['title' => 'Applications for 2026–27 batch', 'tag' => 'Admissions', 'date' => Carbon::parse('2026-02-10'),
                'summary' => 'Admission enquiry counters are open Monday to Friday, 9 AM – 4 PM.'],
            ['title' => 'New smart classrooms inaugurated', 'tag' => 'Campus', 'date' => Carbon::parse('2026-01-30'),
                'summary' => 'Twelve digitally equipped classrooms are now in use across blocks A and C.'],
        ];
    }

    private function programs(): array
    {
        return [
            ['name' => 'B.Sc. Computer Science', 'level' => 'Undergraduate', 'duration' => '3 Years', 'department' => 'Computer Science',
                'description' => 'Foundations in programming, systems, data, and responsible computing practice.'],
            ['name' => 'B.A. English Literature', 'level' => 'Undergraduate', 'duration' => '3 Years', 'department' => 'Arts & Humanities',
                'description' => 'Language, culture, and critical study of literature across periods and regions.'],
            ['name' => 'B.Com. Corporate Secretaryship', 'level' => 'Undergraduate', 'duration' => '3 Years', 'department' => 'Commerce',
                'description' => 'Business studies, accounting, and governance fundamentals for modern careers.'],
            ['name' => 'M.Sc. Mathematics', 'level' => 'Postgraduate', 'duration' => '2 Years', 'department' => 'Mathematics',
                'description' => 'Advanced algebra, analysis, and applied mathematics with research exposure.'],
            ['name' => 'M.A. Economics', 'level' => 'Postgraduate', 'duration' => '2 Years', 'department' => 'Economics',
                'description' => 'Economic theory, data methods, and policy analysis for real-world issues.'],
            ['name' => 'PG Diploma in Journalism', 'level' => 'Postgraduate', 'duration' => '1 Year', 'department' => 'Media Studies',
                'description' => 'Reporting, editing, and media production across print and digital platforms.'],
        ];
    }

    private function events(): array
    {
        return [
            ['id' => 1, 'title' => 'Aarohan 2026', 'date' => Carbon::parse('2026-03-14 10:00'), 'venue' => 'Main Quadrangle',
                'category' => 'Cultural', 'department' => 'Student Affairs',
                'image' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=800&q=80'],
            ['id' => 2, 'title' => 'Future Forward Summit', 'date' => Carbon::parse('2026-04-02 09:30'), 'venue' => 'Innovation Hall',
                'category' => 'Technical', 'department' => 'Computer Science',
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80'],
        ];
    }

    private function placementServices(): array
    {
        return [
            ['icon' => 'user-check', 'title' => 'Career Development',
                'text' => 'Resume clinics, mock interviews, and soft-skills workshops across departments.'],
            ['icon' => 'building', 'title' => 'Industry Connections',
                'text' => 'Guest lectures and internships arranged with partner organizations.'],
            ['icon' => 'briefcase', 'title' => 'Placement Support',
                'text' => 'Campus drive coordination and career guidance from designated officers.'],
            ['icon' => 'book-open', 'title' => 'Training & Internships',
                'text' => 'Aptitude training and internships aligned with degree programs.'],
        ];
    }

    private function recruiters(): array
    {
        return ['TCS', 'Amazon', 'Infosys', 'HDFC Bank', 'Wipro', 'Accenture',
            'Zoho', 'Cognizant', 'Deloitte', 'ICICI Bank', 'Capgemini', 'Flipkart'];
    }

    private function galleryItems(): array
    {
        return [
            ['event_id' => 1, 'title' => 'Aarohan 2026',
                'image' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=800&q=80'],
            ['event_id' => 2, 'title' => 'Future Forward Summit',
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80'],
            ['event_id' => 3, 'title' => 'Founders Day',
                'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=800&q=80'],
            ['event_id' => 4, 'title' => 'Intercollegiate Athletics',
                'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=800&q=80'],
        ];
    }

    /**
     * The question text must match js/data.js exactly: script.js uses it to
     * attach each question to its category for the filter buttons.
     */
    private function faqs(): array
    {
        return [
            ['category' => 'Admissions', 'question' => 'When do applications open?',
                'answer' => 'Admission enquiry counters are open Monday to Friday, 9 AM to 4 PM.'],
            ['category' => 'Admissions', 'question' => 'Are scholarships available?',
                'answer' => 'Yes, merit-based and need-based scholarships are available.'],
            ['category' => 'Academics', 'question' => 'How many programs are offered?',
                'answer' => 'Over 140+ programmes across arts, science, engineering, and technology.'],
            ['category' => 'Campus', 'question' => 'Where are the campuses located?',
                'answer' => 'Coimbatore, Erode, and Salem across Tamil Nadu.'],
            ['category' => 'Placements', 'question' => 'What is the placement record?',
                'answer' => '85% of graduates receive a job offer while studying.'],
        ];
    }
}
