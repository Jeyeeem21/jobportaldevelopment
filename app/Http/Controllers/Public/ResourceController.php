<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function terms(): View
    {
        return view('resources.legal', ['title' => 'Terms of Service', 'content' => \App\Models\SiteSetting::getValue('terms_of_service', '')]);
    }

    public function privacy(): View
    {
        return view('resources.legal', ['title' => 'Privacy Policy', 'content' => \App\Models\SiteSetting::getValue('privacy_policy', '')]);
    }

    public function article(string $slug): View
    {
        $resource = $this->latestResources()->first(fn ($item) => \Illuminate\Support\Str::slug($item['title']) === $slug);
        abort_unless($resource, 404);
        $tips = match ($resource['category']) {
            'Career Planning' => ['List the tasks you enjoy and the skills you can transfer to a new role.', 'Compare job requirements with your current experience and choose one skill to develop.', 'Update your resume with relevant examples and prepare a clear explanation of your career change.'],
            'Remote Work' => ['Agree on working hours, communication channels, and expected results with your team.', 'Prepare a quiet workspace and check your internet and equipment before meetings.', 'Share progress regularly and take breaks that help you maintain a sustainable routine.'],
            'Companies' => ['Read the job description and learn how the company describes its work and values.', 'Ask the interviewer about teamwork, feedback, working hours, and training.', 'Compare their answers with your own priorities before accepting an offer.'],
            'Networking' => ['Introduce yourself with a short explanation of your experience and interests.', 'Ask thoughtful questions and listen to what other professionals share.', 'Follow up respectfully and keep in touch by sharing useful information.'],
            'Personal Brand' => ['Use an accurate headline that describes your skills and the work you want.', 'Keep your experience, resume, and contact details up to date.', 'Review your profile visibility and share only information you want employers to see.'],
            default => ['Choose a specific career goal and define a realistic next step.', 'Identify a skill to practice and find opportunities to demonstrate it.', 'Review your progress regularly and update your plan as your priorities change.'],
        };
        return view('resources.article', compact('resource', 'tips'));
    }

    public function index(): View
    {
        return view('resources.index', [
            'featuredResources' => $this->featuredResources(),
            'latestResources' => $this->latestResources(),
        ]);
    }

    public function resumeGuide(): View
    {
        return view('resources.resume-guide', [
            'sections' => collect([
                [
                    'number' => '01',
                    'icon' => 'contact-round',
                    'title' => 'Contact Information',
                    'description' => 'Make it easy for employers to reach you using accurate and professional contact details.',
                    'tips' => [
                        'Use your complete name as it appears on official documents.',
                        'Add a professional email address and active mobile number.',
                        'Include your city and province instead of your complete home address.',
                        'Add your LinkedIn profile or portfolio when relevant.',
                    ],
                ],
                [
                    'number' => '02',
                    'icon' => 'badge-check',
                    'title' => 'Professional Summary',
                    'description' => 'Introduce your strongest qualifications in a concise and focused opening statement.',
                    'tips' => [
                        'Keep your summary between three and five sentences.',
                        'Mention your role, years of experience, and strongest skills.',
                        'Match your summary to the position you are applying for.',
                        'Avoid generic statements that do not show your value.',
                    ],
                ],
                [
                    'number' => '03',
                    'icon' => 'briefcase-business',
                    'title' => 'Work Experience',
                    'description' => 'Show your impact through achievements, responsibilities, and measurable results.',
                    'tips' => [
                        'List your most recent experience first.',
                        'Use clear action words such as developed, managed, or improved.',
                        'Add numbers and measurable results whenever possible.',
                        'Focus on accomplishments that are relevant to the target role.',
                    ],
                ],
                [
                    'number' => '04',
                    'icon' => 'graduation-cap',
                    'title' => 'Education',
                    'description' => 'Present your academic background clearly and emphasize relevant learning.',
                    'tips' => [
                        'Include the school name, degree, course, and graduation year.',
                        'Add honors, awards, or relevant academic projects.',
                        'Place education before experience when you are a fresh graduate.',
                        'Do not include elementary education unless specifically required.',
                    ],
                ],
                [
                    'number' => '05',
                    'icon' => 'sparkles',
                    'title' => 'Skills',
                    'description' => 'Highlight technical and professional abilities that match the job requirements.',
                    'tips' => [
                        'Prioritize skills mentioned in the job description.',
                        'Separate technical skills from interpersonal skills.',
                        'Avoid listing skills you cannot confidently demonstrate.',
                        'Add proficiency levels only when they are accurate and useful.',
                    ],
                ],
                [
                    'number' => '06',
                    'icon' => 'scan-text',
                    'title' => 'Final Review',
                    'description' => 'Polish your resume before sending it to an employer.',
                    'tips' => [
                        'Check spelling, grammar, dates, and formatting.',
                        'Use a clean layout that is easy to scan.',
                        'Save and submit the file as PDF unless another format is requested.',
                        'Keep the resume concise and remove outdated information.',
                    ],
                ],
            ]),
        ]);
    }

    public function interviewTips(): View
    {
        return view('resources.interview-tips', [
            'stages' => collect([
                [
                    'icon' => 'search-check',
                    'title' => 'Before the Interview',
                    'description' => 'Prepare your information, environment, and answers in advance.',
                    'tips' => [
                        'Research the company, role, products, and recent developments.',
                        'Review the job description and connect it to your experience.',
                        'Prepare examples using the Situation, Task, Action, Result method.',
                        'Test your device, audio, internet connection, and meeting link.',
                        'Prepare appropriate attire and arrive ten to fifteen minutes early.',
                    ],
                ],
                [
                    'icon' => 'messages-square',
                    'title' => 'During the Interview',
                    'description' => 'Communicate clearly, confidently, and professionally.',
                    'tips' => [
                        'Listen carefully and allow the interviewer to finish each question.',
                        'Give structured answers and avoid unnecessary details.',
                        'Use specific examples instead of giving general claims.',
                        'Maintain professional body language and natural eye contact.',
                        'Ask thoughtful questions about the role, team, and expectations.',
                    ],
                ],
                [
                    'icon' => 'send',
                    'title' => 'After the Interview',
                    'description' => 'Follow up professionally and reflect on your performance.',
                    'tips' => [
                        'Send a short thank-you message within twenty-four hours.',
                        'Reaffirm your interest in the role and mention a key discussion point.',
                        'Take note of questions that were difficult for future preparation.',
                        'Respect the hiring timeline provided by the employer.',
                        'Continue applying to other opportunities while waiting.',
                    ],
                ],
            ]),
            'questions' => collect([
                [
                    'question' => 'Tell me about yourself.',
                    'answer' => 'Give a focused overview of your current role, relevant experience, strongest skills, and why the opportunity interests you.',
                ],
                [
                    'question' => 'Why do you want to work here?',
                    'answer' => 'Connect the company’s work, values, or direction with your professional goals and relevant experience.',
                ],
                [
                    'question' => 'What is your greatest strength?',
                    'answer' => 'Choose a strength relevant to the role and support it with a specific example or result.',
                ],
                [
                    'question' => 'What is an area you are improving?',
                    'answer' => 'Mention a genuine but manageable weakness, then explain the concrete steps you are taking to improve it.',
                ],
                [
                    'question' => 'Why should we hire you?',
                    'answer' => 'Summarize the strongest match between your skills, experience, achievements, and the company’s needs.',
                ],
                [
                    'question' => 'Where do you see yourself in five years?',
                    'answer' => 'Describe realistic growth that aligns with the role, industry, and opportunities available within the company.',
                ],
            ]),
        ]);
    }

    private function featuredResources(): Collection
    {
        return collect([
            [
                'icon' => 'file-user',
                'title' => 'Build a Strong Resume',
                'description' => 'Create a clear and professional resume that presents your qualifications effectively.',
                'category' => 'Resume',
                'reading_time' => '10 min read',
                'route' => 'resources.resume-guide',
                'gradient' => 'from-blue-600 to-indigo-800',
            ],
            [
                'icon' => 'messages-square',
                'title' => 'Prepare for Interviews',
                'description' => 'Practice common questions and learn how to communicate your experience confidently.',
                'category' => 'Interview',
                'reading_time' => '12 min read',
                'route' => 'resources.interview-tips',
                'gradient' => 'from-brand-600 to-fuchsia-700',
            ],
            [
                'icon' => 'badge-dollar-sign',
                'title' => 'Salary Negotiation',
                'description' => 'Understand your professional value and negotiate compensation with confidence.',
                'category' => 'Career',
                'reading_time' => '8 min read',
                'route' => 'resources.index',
                'gradient' => 'from-emerald-500 to-teal-700',
            ],
        ]);
    }

    private function latestResources(): Collection
    {
        return collect([
            [
                'icon' => 'briefcase-business',
                'title' => 'How to Start a New Career',
                'description' => 'Plan your career transition and identify skills that can transfer to a new role.',
                'category' => 'Career Planning',
                'reading_time' => '9 min read',
            ],
            [
                'icon' => 'laptop',
                'title' => 'How to Succeed in Remote Work',
                'description' => 'Build productive routines and communicate effectively while working remotely.',
                'category' => 'Remote Work',
                'reading_time' => '7 min read',
            ],
            [
                'icon' => 'building-2',
                'title' => 'Evaluating Company Culture',
                'description' => 'Learn how to determine whether a company’s values and work style match your goals.',
                'category' => 'Companies',
                'reading_time' => '8 min read',
            ],
            [
                'icon' => 'network',
                'title' => 'Professional Networking Basics',
                'description' => 'Build meaningful professional relationships that support your career development.',
                'category' => 'Networking',
                'reading_time' => '6 min read',
            ],
            [
                'icon' => 'user-round-check',
                'title' => 'Creating a Strong Online Profile',
                'description' => 'Present your professional identity clearly across job portals and social platforms.',
                'category' => 'Personal Brand',
                'reading_time' => '8 min read',
            ],
            [
                'icon' => 'trending-up',
                'title' => 'Planning Your Career Growth',
                'description' => 'Set practical goals and create a development plan for your next career milestone.',
                'category' => 'Career Growth',
                'reading_time' => '10 min read',
            ],
        ]);
    }
}
