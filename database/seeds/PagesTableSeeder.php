<?php

use Illuminate\Database\Seeder;

class PagesTableSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ManagePage::insert(array(
                [
                'name' => 'Information',
                'slug' => 'information',
                'description' => '',
                'created_at' => Carbon::now(),
            ],
                [
                'name' => 'Rental Process',
                'slug' => 'rental-process',
                'description' => '',
                'created_at' => Carbon::now(),
            ],
                [
                'name' => 'About Us',
                'slug' => 'about-us',
                'description' => '',
                'created_at' => Carbon::now(),
            ],
                [
                'name' => 'Advertise',
                'slug' => 'advertise',
                'description' => '',
                'created_at' => Carbon::now(),
            ],
                [
                'name' => 'Help',
                'slug' => 'help',
                'description' => '',
                'created_at' => Carbon::now(),
            ],
                [
                'name' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'description' => '',
                'created_at' => Carbon::now(),
            ],
                [
                'name' => 'Term of Use & Limited Liability',
                'slug' => 'term-of-use-&-limited-liability',
                'description' => '',
                'created_at' => Carbon::now(),
            ],
                [
                'name' => 'E-Sign Act Disclosure',
                'slug' => 'e-sign-act-disclosure',
                'description' => '',
                'created_at' => Carbon::now(),
            ],
                [
                'name' => 'Corporate',
                'slug' => 'corporate',
                'description' => '',
                'created_at' => Carbon::now(),
            ],
        ));
    }
}