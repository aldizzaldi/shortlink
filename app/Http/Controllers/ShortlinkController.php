<?php

namespace App\Http\Controllers;

use App\Models\Shortlink;
use Illuminate\Http\Request;

class ShortlinkController extends Controller
{
    // Redirect: short link → URL asli + UTM
    public function redirect($code)
    {
        $link = Shortlink::findOrFail($code);

        $params = array_filter([
            'utm_source'   => $link->utm_source,
            'utm_medium'   => $link->utm_medium,
            'utm_campaign' => $link->utm_campaign,
            // 'utm_content'  => $link->utm_content,
            // 'utm_term'     => $link->utm_term,
        ]);

        $fullUrl = $link->destination_url;
        if (!empty($params)) {
            $fullUrl .= '?' . http_build_query($params);
        }

        $link->increment('clicks');

        return redirect()->away($fullUrl, 301);
    }

    // Buat short link baru
    public function create(Request $request)
    {
        $request->validate([
            'destination_url' => 'required|url',
        ]);

        $code = $request->input('custom_code')
            ?? substr(md5(uniqid()), 0, 7);

        Shortlink::create([
            'code'            => $code,
            'destination_url' => $request->destination_url,
            'utm_source'      => $request->utm_source,
            'utm_medium'      => $request->utm_medium,
            'utm_campaign'    => $request->utm_campaign,
            // 'utm_content'     => $request->utm_content,
            // 'utm_term'        => $request->utm_term,
        ]);

        return response()->json([
            'short_url' => url($code),
            'code'      => $code,
        ]);
    }

    // Lihat semua link
    public function index()
    {
        return response()->json(Shortlink::all());
    }
}
