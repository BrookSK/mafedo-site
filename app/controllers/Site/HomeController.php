<?php

declare(strict_types=1);

namespace App\Controllers\Site;

use App\Core\Controller;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;

final class HomeController extends Controller
{
    public function index(): void
    {
        $companyName = (string) Setting::get('company_name', 'Mafedo Engenharia');

        $this->view('site/home', [
            'meta' => [
                'title'       => c('home.seo_title') ?: $companyName,
                'description' => c('home.seo_description'),

                'hero_header' => true,
                'structured'  => [
                    '@context' => 'https://schema.org',
                    '@type'    => 'GeneralContractor',
                    'name'     => $companyName,
                    'url'      => base_url(),
                    'logo'     => asset('images/brand/icon-512.png'),
                    'image'    => asset('images/brand/og-mafedo.jpg'),
                    'slogan'   => c('geral.tagline'),
                    'areaServed' => 'São Paulo, SP',
                    'email'    => Setting::get('contact_email', ''),
                    'telephone' => Setting::get('contact_phone', ''),
                ],
            ],
            'featuredServices' => (new Service())->featured(6),
            'featuredProjects' => (new Project())->featured(6),
        ]);
    }
}
