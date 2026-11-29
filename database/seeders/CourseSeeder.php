<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
   
    public function run(): void
    {
        $courses= [
            [
                "cde" => "MTH107",
                "name" => "General Mathematics",
                "credits" => 3,
                "prerequisites" => "Introductory Mathematics",
                "description" => "This course outline is divided into two major parts. Part 1 consists of 
                foundational material and Part 2 consists of application of concepts formulated in Part 1. 
                It is therefore advisable to take topics in Part 2 only after completing topics in Part 1.
                Each Unit consists of three major topics. Part 1 is made up of Algebra, Geometry and Calculus 
                and Part 2 deals with Complex Numbers, Analysis and Matrices."
            ],
            [
                "cde" => "ITT201",
                "name" => "Data Communication and Network",
                "credits" => 3,
                "prerequisites" => null,
                "description" => "This introductory course in Data Communications and Networks is designed to
                give students an understanding of networks and how they can be used in organizations to increase
                efficiency. It will also introduce IP addressing and subnets and briefly look at security issues
                in networking."                          
            ],
            [
                "cde" => "ITT210",
                "name" => "Database Management System",
                "credits" => 3,
                "prerequisites" => null,
                "description" => "This course covers the concepts related to database management and design using
                a variant of MYSQL. With the use of database systems, students will understand the capabilities and
                limitations of a system.  Lectures will cover database relational database design, normalization,
                SQL queries, report, database data and documentation. In-class activities will focus on creating
                interactive and secure database applications."                          
            ],
            [
                "cde" => "ITT307",
                "name" => "Internet Authoring II",
                "credits" => 3,
                "prerequisites" => "Internet Authoring I",
                "description" => "This course continues from Internet Authoring I, covering some of the same topics
                in more depth. This course includes coverage of topics in networking technologies for the web, web
                UI design and site design, client-server architecture and client-side and server-side programming.
                It covers relevant topics in e-commerce, web security, and engineering concepts such as the three-tier
                architecture and frameworks for the web. It provides an introduction to mobile web issues and web
                multimedia."                         
            ],
            [
                "cde" => "ITT318",
                "name" => "Cloud Computing",
                "credits" => 3,
                "prerequisites" => null,
                "description" => "This course will introduce students to the concept of cloud computing and the
                development business related solutions using cloud based services such as Amazon AWS Cloud,
                Microsoft Azure Cloud and the Google Cloud platform."                       
            ],
            [
                "cde" => "ITT309",
                "name" => "Computer Security",
                "credits" => 3,
                "prerequisites" => "Data Communications & Networks I",
                "description" => "This course introduces students to computer security techniques that are used
                to protect computer systems, and data against unauthorized cyber attacks."                         
            ],
            [
                "cde" => "ITT314",
                "name" => "Cisco CCNA",
                "credits" => 3,
                "prerequisites" => "Computer Information Essentials",
                "description" => "This course introduces students to computer networking based on the Cisco Certified
                Network Associate CCNA curriculum. Students will gain knowledge about network design, IP addressing,
                routing and switching and troubleshooting techniques used in network environments"                       
            ],
            [
                "cde" => "ITT319",
                "name" => "Ethical Hacking and Penetration Testing",
                "credits" => 3,
                "prerequisites" => "Computer Security",
                "description" =>"This course introduces students principles of ethical hacking and penetration
                techniques used to evaluate the security of computer systems. Students will explore methods
                for identifying and assessing vulnerabilities in information systems and networks while
                adhering to ethical guidelines."                       
            ],
            [
                "cde" => "ITT411",
                "name" => "Project+",
                "credits" => 3,
                "prerequisites" => null,
                "description" => "This course introduce students to project management techniques used to
                plan and manage projects effectively. Students will gain practical skills applicable
                across different sectors of business and technology."                       
            ],
            [
                "cde" => "ITT212",
                "name" => "Python Programming",
                "credits" => 3,
                "prerequisites" => "Programming Techniques",
                "description" => "This course provides a comprehensive introduction to computer programming
                using Python. Students will develop practical coding skills  and apply programming techniques
                to solve real world situations."                        
            ],
        ];
        foreach ($courses as $course) {
            Course::updateOrCreate(["cde" => $course["cde"]], $course);
        }
        
    }
}
