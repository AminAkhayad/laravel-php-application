<?php 

namespace App\Http\Controllers;

use App\Models\User; 
use Artesaos\SEOTools\Facades\SEOTools;
class ContactController extends Controller
{
    public function show()
    {
        SEOTools::setTitle('Contact');
        SEOTools::setDescription('Neem contact met ons op voor meer informatie.');
        SEOTools::opengraph()->setUrl('https://my-laravel-app.ddev.site/contact');
        SEOTools::opengraph()->addProperty('type', 'articles');
        SEOTools::jsonLd()->addImage('img/icons/logo.png');
        return view('contact'); 
    }
   
}
