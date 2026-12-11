<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsHubSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed demo users (all 4 roles)
        $users = [
            [
                'name'       => 'Admin User',
                'email'      => 'admin@newshub.local',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'Admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Editor User',
                'email'      => 'editor@newshub.local',
                'password'   => password_hash('editor123', PASSWORD_DEFAULT),
                'role'       => 'Editor',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Author One',
                'email'      => 'author@newshub.local',
                'password'   => password_hash('author123', PASSWORD_DEFAULT),
                'role'       => 'Author',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Author Two',
                'email'      => 'author2@newshub.local',
                'password'   => password_hash('author123', PASSWORD_DEFAULT),
                'role'       => 'Author',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Reader User',
                'email'      => 'reader@newshub.local',
                'password'   => password_hash('reader123', PASSWORD_DEFAULT),
                'role'       => 'Reader',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($users as $user) {
            $exists = $this->db->table('users')->where('email', $user['email'])->get()->getRowArray();
            if (! $exists) {
                $this->db->table('users')->insert($user);
            }
        }

        // 2. Seed categories
        $categoryNames = ['Technology', 'Business', 'Sports', 'Health', 'Education', 'Entertainment'];
        foreach ($categoryNames as $name) {
            $exists = $this->db->table('categories')->where('name', $name)->get()->getRowArray();
            if (! $exists) {
                $this->db->table('categories')->insert([
                    'name'       => $name,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Only seed sample articles if articles table is empty
        if ($this->db->table('articles')->countAllResults() > 0) {
            return;
        }

        $editor  = $this->db->table('users')->where('email', 'editor@newshub.local')->get()->getRowArray();
        $author1 = $this->db->table('users')->where('email', 'author@newshub.local')->get()->getRowArray();
        $author2 = $this->db->table('users')->where('email', 'author2@newshub.local')->get()->getRowArray();

        $catRows = $this->db->table('categories')->get()->getResultArray();
        $cats = [];
        foreach ($catRows as $row) {
            $cats[$row['name']] = (int) $row['id'];
        }

        $articles = [
            [
                'title'        => 'CodeIgniter 4 Released With Improved Routing and Security',
                'category_id'  => $cats['Technology'],
                'user_id'      => $author1['id'],
                'image'        => null,
                'summary'      => 'A quick look at MVC structure, filters, and CSRF protection in CodeIgniter 4.',
                'content'      => "CodeIgniter 4 is a lightweight PHP framework built for clean MVC development.\n\nStudents can use migrations, models, validation rules, and route filters to build secure web applications quickly.",
                'status'       => 'Published',
                'reviewed_by'  => $editor['id'],
                'review_note'  => 'Approved for publication.',
                'published_at' => date('Y-m-d H:i:s', strtotime('-6 days')),
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Local Tech Startups Expand Campus Hiring Programs',
                'category_id'  => $cats['Business'],
                'user_id'      => $author1['id'],
                'image'        => null,
                'summary'      => 'Software companies are offering internships to final-year computer science students.',
                'content'      => "Several regional technology firms announced summer internship tracks for undergraduate engineering students.\n\nApplicants are evaluated on core web development, SQL databases, and problem-solving skills.",
                'status'       => 'Published',
                'reviewed_by'  => $editor['id'],
                'review_note'  => 'Looks good.',
                'published_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Inter-College Football Tournament Begins This Weekend',
                'category_id'  => $cats['Sports'],
                'user_id'      => $author2['id'],
                'image'        => null,
                'summary'      => 'Twelve college teams will compete in the annual knockout championship.',
                'content'      => "The annual inter-college football tournament kicks off at the main university ground on Saturday morning.\n\nMatches will follow a group stage and knockout format over two weeks.",
                'status'       => 'Published',
                'reviewed_by'  => $editor['id'],
                'review_note'  => 'Published.',
                'published_at' => date('Y-m-d H:i:s', strtotime('-4 days')),
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Simple Habits for Better Sleep During Exam Season',
                'category_id'  => $cats['Health'],
                'user_id'      => $author2['id'],
                'image'        => null,
                'summary'      => 'Health experts advise keeping a steady sleep schedule before final exams.',
                'content'      => "Pulling all-nighters often reduces memory retention and focus during exams.\n\nDoctors recommend 7 to 8 hours of sleep, short study breaks, and regular hydration.",
                'status'       => 'Published',
                'reviewed_by'  => $editor['id'],
                'review_note'  => 'Verified and approved.',
                'published_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'University Library Adds Digital Archive for Past Papers',
                'category_id'  => $cats['Education'],
                'user_id'      => $author1['id'],
                'image'        => null,
                'summary'      => 'Students can now search and download previous semester question papers online.',
                'content'      => "The central library launched a new online portal containing scanned question papers from the last five years.\n\nAccess is free for all enrolled students using their campus email accounts.",
                'status'       => 'Published',
                'reviewed_by'  => $editor['id'],
                'review_note'  => 'Approved.',
                'published_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Annual Cultural Fest Schedule Announced by Student Council',
                'category_id'  => $cats['Entertainment'],
                'user_id'      => $author2['id'],
                'image'        => null,
                'summary'      => 'Music, drama, and coding competitions will run across three days next month.',
                'content'      => "The student council has published the full timetable for this year's cultural and technical fest.\n\nRegistration desks open near the auditorium from Monday.",
                'status'       => 'Published',
                'reviewed_by'  => $editor['id'],
                'review_note'  => 'Approved.',
                'published_at' => date('Y-m-d H:i:s', strtotime('-1 day')),
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Open Source Workshop Introduces Git and Linux Basics',
                'category_id'  => $cats['Technology'],
                'user_id'      => $author1['id'],
                'image'        => null,
                'summary'      => 'Second-year CSE students attended a hands-on session on version control.',
                'content'      => "The Computer Science club organized a beginner workshop covering Git commits, branches, and basic Linux commands.\n\nMore than 80 students participated in the lab session.",
                'status'       => 'Published',
                'reviewed_by'  => $editor['id'],
                'review_note'  => 'Good coverage.',
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'New Campus Wi-Fi Upgrade Planned for Hostels',
                'category_id'  => $cats['Technology'],
                'user_id'      => $author1['id'],
                'image'        => null,
                'summary'      => 'IT department plans router upgrades across all student hostel blocks.',
                'content'      => "The campus network team is preparing to replace older access points in residential blocks.\n\nThis article is currently submitted and waiting for editor approval.",
                'status'       => 'Submitted',
                'reviewed_by'  => null,
                'review_note'  => null,
                'published_at' => null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Draft Notes on Student Entrepreneurship Club',
                'category_id'  => $cats['Business'],
                'user_id'      => $author1['id'],
                'image'        => null,
                'summary'      => 'Work-in-progress draft about upcoming startup pitch event.',
                'content'      => "This is a draft article created by Author One.\n\nIt can be edited and submitted for editor review.",
                'status'       => 'Draft',
                'reviewed_by'  => null,
                'review_note'  => null,
                'published_at' => null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Unverified Rumor About Exam Timetable Change',
                'category_id'  => $cats['Education'],
                'user_id'      => $author2['id'],
                'image'        => null,
                'summary'      => 'Sample rejected article to demonstrate review feedback.',
                'content'      => "This article did not cite an official notice from the exam cell.",
                'status'       => 'Rejected',
                'reviewed_by'  => $editor['id'],
                'review_note'  => 'Please attach official exam cell circular before resubmitting.',
                'published_at' => null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        $this->db->table('articles')->insertBatch($articles);
    }
}
