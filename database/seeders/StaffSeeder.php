<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Staff;
use Illuminate\Support\Facades\Storage;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staff= [
            ["name" => "Peter McDonald", "position" => "Head of Department", "phone"=> "1876 776-5642",
            "email"=> "petermcdon@faculty.uoe.edu.jm", "file" => "petermcdonald.jpg"],
            
            ["name" => "Tamara Brown", "position"=> "Lecturer", "phone"=> "1876 776-5643",
            "email" => "tbrown@faculty.uoe.edu.jm", "file"=>"tamarabrown.jpg"                
            ],
            
            ["name" => "Troy Wilson", "position"=> "Lecturer", "phone"=> "1876 776-5644",
            "email" => "twilson@faculty.uoe.edu.jm", "file"=>"troywilson.jpg"
            ],
            
            ["name" => "Byron James", "position"=> " Adjunct Lecturer", "phone"=> "1876 776-5645",
            "email" => "bjames@faculty.uoe.edu.jm", "file"=>"byronjames.jpg"
            ],
            
            ["name" => "Talita Walker", "position"=> "Adjunct Lecturer", "phone"=> "1876 776-5646",
            "email" => "twalker@faculty.uoe.edu.jm", "file"=>"talitawalker.jpg"
            ]
        ];
        
        foreach ($staff as $member) {
            $path = "staff/" . $member["file"];
            
            //This copies the photo to the staff folder
            Storage::disk("public")->put(
                $path, file_get_contents(database_path("seeders/photos/" . $member["file"]))
            );
                
            Staff::updateOrCreate(
                ["email" => $member["email"]],
                [
                    "name"=>$member["name"],
                    "position"=>$member["position"],
                    "phone"=>$member["phone"],
                    "photo"=>$path,
                ]
            );
        }
            
    }
}
