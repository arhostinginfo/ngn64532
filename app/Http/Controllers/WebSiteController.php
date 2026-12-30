<?php

namespace App\Http\Controllers;

use App\Models\
{
    WelcomeNote,
    Officers,
    Navbars,
    Slider,
    Marquees,
    Famouslocations,
    Yojna,
    Abhiyans,
    Gallary,
    PDFUpload,
    ContactDakhala

};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebSiteController extends Controller
{
    public function index()
    {

        $welcomenote = WelcomeNote::where('is_deleted', 0)
                ->where('is_active', 1)
                ->orderBy('id', 'desc')
                ->first();

        // $officers = Officers::where('is_deleted',0)
        //         ->where('is_active', 1)
        //         ->orderBy('id', 'desc')
        //         ->get();

        $officerData =  Officers::where('is_deleted',0)
                ->where('is_active', 1)
                ->where('type', '=',  'Officer')
                ->orderBy('sequence_officer', 'asc')
                ->get();
        $sadsyaAll  =Officers::where('is_deleted',0)
                ->where('is_active', 1)
                ->where('type', '=',  'Sadsya')
                ->orderBy('sequence_general', 'asc')
                ->get();



        // home page shows only the latest few; the full gallery is on /gallery/{photos|videos}
        $photoCount    = $this->galleryQuery('photos')->count();
        $gallay_photos = $this->galleryQuery('photos')->take(self::HOME_PHOTOS)->get();
        $videoCount    = $this->galleryQuery('videos')->count();
        $gallay_videos = $this->galleryQuery('videos')->take(self::HOME_VIDEOS)->get();


        $navbar =  Navbars::where('is_deleted',0)
                ->where('is_active', 1)
                ->orderBy('id', 'desc')
                ->first();

        $slider = Slider::where('is_deleted',0)
                ->where('is_active', 1)        
                ->orderBy('id', 'desc')
                ->get();

       $marquee = Marquees::where('is_deleted', 0)
                    ->where('is_active', 1)       
                    ->orderBy('id', 'asc')
                    ->pluck('message')   // get only the message column
                    ->implode(' | ');    // join with |

        $yojna_all = Yojna::where('is_deleted',0)
                ->where('is_active', 1)
                ->orderBy('id', 'desc')
                ->get();


        $AbhiyanAll = Abhiyans::where('is_deleted',0)
                ->where('is_active', 1)        
                ->orderBy('id', 'desc')
                ->get();

         $famouslocations = Famouslocations::where('is_deleted',0)
                ->where('is_active', 1)
                ->orderBy('id', 'desc')
                ->get();  
                
         $pdf_all = PDFUpload::where([
					'is_deleted'=>0,
				])
                ->where('is_active', 1)
                ->orderBy('id', 'desc')
                ->get();

        $stateLeaders = \App\Models\StateLeader::forSite();

        return view('website.index', compact('stateLeaders','welcomenote','gallay_photos', 'gallay_videos', 'navbar', 'slider', 'marquee', 'famouslocations', 'AbhiyanAll', 'yojna_all','officerData','sadsyaAll','pdf_all','photoCount','videoCount'));
    }


    /** Home page shows this many gallery items; batches of PAGE_* on the gallery page. */
    const HOME_PHOTOS = 8;
    const HOME_VIDEOS = 3;
    const PAGE_PHOTOS = 16;
    const PAGE_VIDEOS = 6;

    private function galleryQuery(string $type)
    {
        return Gallary::where('is_deleted', 0)
            ->where('is_active', 1)
            ->where('type_attachment', $type === 'photos' ? 'Image' : 'Video')
            ->orderBy('id', 'desc');
    }

    /** Full photo or video gallery; ?partial=1 returns the next batch as JSON for loading while scrolling. */
    public function gallery(Request $request, $type)
    {
        $items = $this->galleryQuery($type)
            ->paginate($type === 'photos' ? self::PAGE_PHOTOS : self::PAGE_VIDEOS)->withQueryString();

        if ($request->boolean('partial')) {
            return response()->json([
                'html'      => view('website.partials.gallery-cards', compact('items', 'type'))->render(),
                'next_page' => $items->hasMorePages() ? $items->currentPage() + 1 : null,
            ]);
        }

        $navbar = Navbars::where('is_deleted', 0)->where('is_active', 1)->orderBy('id', 'desc')->first();
        $title  = $type === 'photos' ? 'छायाचित्र प्रदर्शनी' : 'चलतचित्र प्रदर्शनी';
        return view('website.gallery', compact('items', 'type', 'navbar', 'title'));
    }

    public function dakhalaStore(Request $request)
    {
        $data = $request->validateWithBag('dakhala', [
            'mobile_no'        => ['required', 'regex:/^[6-9]\d{9}$/'],
            'applicant_name'   => 'required|string|max:255',
            'applicant_email'   => 'required|email|max:255',
            'print_name'       => 'required|string|max:255',
            'address'          => 'required|string|max:255',
            'certificate_type' => 'required|string|max:255',
        ], [
        'mobile_no.*'        => 'कृपया ६ ते ९ ने सुरू होणारा १० अंकी मोबाईल नंबर टाका.',
        'applicant_name.*'   => 'कृपया अर्जदाराचे नाव भरा.',
        'applicant_email.*'  => 'कृपया योग्य ईमेल पत्ता टाका.',
        'print_name.*'       => 'कृपया अर्जावर छापायचे नाव भरा.',
        'address.*'          => 'कृपया पत्ता/माहिती भरा (जास्तीत जास्त २५५ अक्षरे).',
        'certificate_type.*' => 'कृपया दाखल्याचा प्रकार निवडा.',
    ]);

        try {
            ContactDakhala::create($data);

            return redirect()->back()
                ->with('dakhala_success', 'आपला अर्ज यशस्वीरित्या सबमिट झाला आहे.')
                ->withFragment('dakhala');

        } catch (\Exception $e) {

            \Log::error($e);

            return redirect()->back()
                ->with('dakhala_error', 'काहीतरी चूक झाली. कृपया पुन्हा प्रयत्न करा.')
                ->withFragment('dakhala');
        }
    }


        public function contactStore(Request $request)
    {
        $data = $request->validate([
            'mobile_no'        => ['required', 'regex:/^[6-9]\d{9}$/'],
            'applicant_name'   => 'required|string|max:255',
            'applicant_email'   => 'required|email|max:255',
            'print_name'       => 'required|string|max:255',
            'address'          => 'required|string',
            'certificate_type' => 'required|string',
        ]);

        try {
            ContactDakhala::create($data);

            return redirect()->back()
                ->with('dakhala_success', 'आपला अर्ज यशस्वीरित्या सबमिट झाला आहे.')
                ->withFragment('dakhala');

        } catch (\Exception $e) {

            \Log::error($e);

            return redirect()->back()
                ->with('dakhala_error', 'काहीतरी चूक झाली. कृपया पुन्हा प्रयत्न करा.')
                ->withFragment('dakhala');
        }
    }
    
}
