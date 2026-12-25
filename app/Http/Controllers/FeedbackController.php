<?php

namespace App\Http\Controllers;

use App\Models\DataFeedbackSeller;
use App\Models\DataTestimoni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * FeedbackController sesuai Class Diagram TravSure v1.0:
 * + saveDraft(id : int, feedback : string)
 * + submitFeedback(id : int, feedback : string)
 *
 * 5026241150_Muhammad Rafi Aryandono_Mengelola Testimoni
 */
class FeedbackController extends Controller
{
    /**
     * UC Mengelola Testimoni (langkah 4).
     *
     * 4. Mengisi kolom feedback -> 4.1 Klik Draft
     * -> 4.1.1 saveDraft(id, feedback)
     */
    public function saveDraft(Request $request, int $id): RedirectResponse
    {
        // Memeriksa autentikasi Seller.
        if (! Auth::guard('seller')->check()) {
            return redirect()->route('seller.login');
        }

        $seller = Auth::guard('seller')->user();

        // Memastikan testimoni milik seller yang login.
        DataTestimoni::findById($id, $seller->id_akun_seller);

        $feedback = $request->validate([
            'feedback' => ['required', 'string', 'max:1000'],
        ], [
            'feedback.required' => 'Kolom feedback tidak boleh kosong.',
            'feedback.max' => 'Feedback maksimal 1000 karakter.',
        ])['feedback'];

        // 4.1.1.1 storeDraft(feedback) ke Browser Session Storage.
        session()->put("draft_feedback.{$id}", $feedback);

        // 4.1.1.2 Draft tersimpan.
        // 4.1.1.2.1 konfirmasiDraft()
        // 4.1.1.2.1.1 Draft berhasil disimpan.
        return redirect()
            ->route('seller.testimoni.show', $id)
            ->with('success', 'Draft berhasil disimpan.');
    }

    /**
     * UC Mengelola Testimoni (langkah 5).
     *
     * 5. Mengisi kolom feedback -> 5.1 Klik Kirim Tanggapan
     * -> 5.1.1 submitFeedback(id, feedback)
     */
    public function submitFeedback(Request $request, int $id): RedirectResponse
    {
        // Memeriksa autentikasi Seller.
        if (! Auth::guard('seller')->check()) {
            return redirect()->route('seller.login');
        }

        $seller = Auth::guard('seller')->user();

        // Memastikan testimoni milik seller yang login.
        DataTestimoni::findById($id, $seller->id_akun_seller);

        $feedback = $request->validate([
            'feedback' => ['required', 'string', 'max:1000'],
        ], [
            'feedback.required' => 'Kolom feedback tidak boleh kosong.',
            'feedback.max' => 'Feedback maksimal 1000 karakter.',
        ])['feedback'];

        // 5.1.1.1 saveFeedback(id, feedback) ke Data Feedback Seller.
        DataFeedbackSeller::saveFeedback($id, $seller->id_akun_seller, $feedback);

        // Draft dihapus karena tanggapan sudah dikirim.
        session()->forget("draft_feedback.{$id}");

        // 5.1.1.2 Feedback berhasil disimpan.
        // 5.1.1.2.1 konfirmasiPengiriman()
        // 5.1.1.2.1.1 Tanggapan berhasil dikirim.
        return redirect()
            ->route('seller.testimoni.show', $id)
            ->with('success', 'Tanggapan berhasil dikirim.');
    }
}