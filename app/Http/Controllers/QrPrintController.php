<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class QrPrintController extends Controller
{
    public function preview(RestaurantTable $table, Request $request)
    {
        $data = $this->buildViewData($table, $request);

        return view('qr.print', $data);
    }

    public function pdf(RestaurantTable $table, Request $request)
    {
        $data = $this->buildViewData($table, $request);

        $pdf = Pdf::loadView('qr.print', $data)
            ->setPaper(strtolower($request->input('size', 'a4')), 'portrait');

        return $pdf->download("qr-table-{$table->number}.pdf");
    }

    public function downloadPng(RestaurantTable $table, Request $request): Response
    {
        $table->load('store');

        $size = strtoupper($request->input('size', 'A4'));
        $scale = $size === 'A5' ? 12 : 17;

        $menuUrl = $request->getSchemeAndHttpHost().'/menu/'.$table->qr_token;

        $pngData = (new QRCode(new QROptions([
            'eccLevel' => EccLevel::M,
            'outputType' => 'png',
            'addQuietzone' => true,
            'scale' => $scale,
            'imageBase64' => false,
        ])))->render($menuUrl);

        return response($pngData)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', "attachment; filename=\"qr-table-{$table->number}.png\"");
    }

    private function storageFileToDataUri(string $relativePath): ?string
    {
        $path = storage_path('app/public/' . $relativePath);

        if (! file_exists($path)) {
            return null;
        }

        $mime = mime_content_type($path);

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }

    private function buildViewData(RestaurantTable $table, Request $request): array
    {
        $table->load('store');

        $menuUrl = $request->getSchemeAndHttpHost().'/menu/'.$table->qr_token;

        $qrCode = (new QRCode(new QROptions([
            'eccLevel'     => EccLevel::M,
            'outputType'   => 'svg',
            'addQuietzone' => true,
        ])))->render($menuUrl);

        $bgType     = $request->input('bg_type', 'color');
        $bgColor    = $request->input('bg_color', '#ffffff');
        $bgTemplate = $request->input('bg_template', 'minimal');
        $bgImage    = null;

        if ($bgType === 'image' && $request->input('bg_image')) {
            $bgImage = $this->storageFileToDataUri($request->input('bg_image'));
        }

        $logoDataUri = $table->store->logo
            ? $this->storageFileToDataUri($table->store->logo)
            : null;

        return [
            'table'       => $table,
            'store'       => $table->store,
            'qrCode'      => $qrCode,
            'menuUrl'     => $menuUrl,
            'size'        => strtoupper($request->input('size', 'A4')),
            'bgType'      => $bgType,
            'bgColor'     => $bgColor,
            'bgTemplate'  => $bgTemplate,
            'bgImage'     => $bgImage,
            'logoDataUri' => $logoDataUri,
        ];
    }
}
