<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\WebPagesController;

class WhyController extends WebPagesController
{
    public function index(string $lang = 'fr')
    {
        $langSwitcherUrls = [
            'fr' => route('why',    ['lang' => 'fr']),
            'en' => route('why.en', ['lang' => 'en']),
        ];

        // Wrong-language path (e.g. /en/sous-traitance-bulgarie) -> 301 to the canonical one
        $canonical = trim((string) parse_url($langSwitcherUrls[$lang] ?? $langSwitcherUrls['fr'], PHP_URL_PATH), '/');
        if (trim(request()->path(), '/') !== $canonical) {
            return redirect()->to(url($canonical), 301);
        }

        return view('web.why', array_merge(
            $this->commonForWebPages($lang),
            compact('langSwitcherUrls')
        ));
    }
}
