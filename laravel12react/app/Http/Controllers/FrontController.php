<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;


class FrontController extends Controller
{
    public function Home(){
        $data['title'] = "This Home page";
        $data['mass'] = "Today`s pitha was too good";

        $data['pithas'] = ['Bhapa Pitha', 'Chitoi Pitha','Patishapta Pitha'];

        $data['student']= Student::all();
        return Inertia::render('Home', $data);

    }
    public function About(){
        return Inertia::render('About');

    }
    public function Contact(){
        return Inertia::render('Contact');

    }
}
