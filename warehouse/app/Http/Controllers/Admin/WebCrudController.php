<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use App\Models\Penelitian;
use App\Models\Berita;
use App\Models\GaleriAlbum;
use App\Services\FilebaseStorage;
use Illuminate\Http\Request;

class WebCrudController extends Controller
{
    // Visi Misi / Poin Tentang (disimpan ke tabel Konten)
    public function storePoinTentang(Request $permintaan) {
        $validated = $permintaan->validate(['content' => 'required']);
        $uniqueKey = 'about_bullet_' . time() . '_' . rand(100, 999);
        Konten::create([
            'section' => 'about_bullet',
            'key'     => $uniqueKey,
            'value'   => $validated['content'],
            'type'    => 'text',
        ]);
        return back()->with('success', 'Visi Misi ditambahkan!');
    }
    public function destroyPoinTentang($id) {
        Konten::where('section', 'about_bullet')->where('id', $id)->delete();
        return back()->with('success', 'Visi Misi dihapus!');
    }


    protected function parseJsonInput($value) {
        if (is_array($value)) return array_values(array_filter($value));
        if (is_string($value) && trim($value) !== '') {
            $decoded = json_decode($value, true);
            return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }
        return null;
    }

    // Penelitian
    public function storePenelitian(Request $permintaan) {
        $data = $permintaan->validate([
            'title'        => 'required',
            'description'  => 'required',
            'image_path'   => 'required|image',
            'code'         => 'nullable|string',
            'field'        => 'nullable|string',
            'status_riset' => 'nullable|string',
            'facility'     => 'nullable|string',
            'location'     => 'nullable|string',
            'peneliti'     => 'nullable|string',
            'tujuan'       => 'nullable|string',
            'roadmap'      => 'nullable',
            'params'       => 'nullable',
            'benchmarks'   => 'nullable',
            'metrics'      => 'nullable',
        ]);
        if ($permintaan->hasFile('image_path')) {
            $data['image_path'] = FilebaseStorage::upload($permintaan->file('image_path'), 'pengunjung/penelitian');
        }
        
        foreach (['roadmap', 'params', 'benchmarks', 'metrics'] as $jsonField) {
            if (isset($data[$jsonField])) {
                $data[$jsonField] = $this->parseJsonInput($data[$jsonField]);
            }
        }

        Penelitian::create($data);
        return back()->with('success', 'Penelitian berhasil ditambahkan!');
    }
    public function updatePenelitian(Request $permintaan, $id) {
        $penelitian = Penelitian::findOrFail($id);
        $data = $permintaan->validate([
            'title'        => 'required',
            'description'  => 'required',
            'image_path'   => 'nullable|image',
            'code'         => 'nullable|string',
            'field'        => 'nullable|string',
            'status_riset' => 'nullable|string',
            'facility'     => 'nullable|string',
            'location'     => 'nullable|string',
            'peneliti'     => 'nullable|string',
            'tujuan'       => 'nullable|string',
            'roadmap'      => 'nullable',
            'params'       => 'nullable',
            'benchmarks'   => 'nullable',
            'metrics'      => 'nullable',
        ]);
        if ($permintaan->hasFile('image_path')) {
            FilebaseStorage::delete($penelitian->image_path);
            $data['image_path'] = FilebaseStorage::upload($permintaan->file('image_path'), 'pengunjung/penelitian');
        }

        foreach (['roadmap', 'params', 'benchmarks', 'metrics'] as $jsonField) {
            if (array_key_exists($jsonField, $data)) {
                $data[$jsonField] = $this->parseJsonInput($data[$jsonField]);
            }
        }

        $penelitian->update($data);
        return back()->with('success', 'Penelitian berhasil diperbarui!');
    }
    public function destroyPenelitian($id) {
        $penelitian = Penelitian::findOrFail($id);
        FilebaseStorage::delete($penelitian->image_path);
        $penelitian->delete();
        return back()->with('success', 'Penelitian berhasil dihapus!');
    }

    // Berita
    public function storeBerita(Request $permintaan) {
        $data = $permintaan->validate([
            'category'   => 'required',
            'title'      => 'required',
            'description'=> 'required',
            'date'       => 'nullable',
            'image_path' => 'nullable|image',
            'status'     => 'required|in:published,draft',
        ]);
        if ($permintaan->hasFile('image_path')) {
            $data['image_path'] = FilebaseStorage::upload($permintaan->file('image_path'), 'pengunjung/berita');
        }
        Berita::create($data);
        return back()->with('success', 'Berita ditambahkan!');
    }
    public function updateBerita(Request $permintaan, $id) {
        $berita = Berita::findOrFail($id);
        $data = $permintaan->validate([
            'category'   => 'required',
            'title'      => 'required',
            'description'=> 'required',
            'date'       => 'nullable',
            'image_path' => 'nullable|image',
            'status'     => 'required|in:published,draft',
        ]);
        if ($permintaan->hasFile('image_path')) {
            FilebaseStorage::delete($berita->image_path);
            $data['image_path'] = FilebaseStorage::upload($permintaan->file('image_path'), 'pengunjung/berita');
        }
        $berita->update($data);
        return back()->with('success', 'Berita diperbarui!');
    }
    public function destroyBerita($id) {
        $berita = Berita::findOrFail($id);
        FilebaseStorage::delete($berita->image_path);
        $berita->delete();
        return back()->with('success', 'Berita dihapus!');
    }

    // Galeri
    public function storeGaleri(Request $permintaan) {
        $permintaan->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'images'       => 'required|array|min:1|max:10',
            'images.*'     => 'file|mimes:jpeg,png,jpg,webp,gif,mp4,webm,ogg,mov,avi,mkv|max:102400',
        ], [
            'images.max'     => 'Maksimal 10 file media (foto/video) yang dapat diunggah dalam satu album.',
            'images.min'     => 'Minimal 1 file foto atau video harus diunggah.',
            'images.*.max'   => 'File ke-:position maksimal berukuran 100 MB.',
            'images.*.file'  => 'File ke-:position bukan berupa berkas yang valid.',
            'images.*.mimes' => 'Format file ke-:position tidak didukung. Gunakan format foto (JPG, PNG, WEBP, GIF) atau video (MP4, WEBM, OGG, MOV).',
        ]);

        $photoPaths = [];
        if ($permintaan->hasFile('images')) {
            foreach ($permintaan->file('images') as $file) {
                $photoPaths[] = FilebaseStorage::upload($file, 'pengunjung/galeri');
            }
        }

        GaleriAlbum::create([
            'title'       => $permintaan->title,
            'description' => $permintaan->description,
            'event_date'  => now(),
            'photos'      => $photoPaths,
        ]);

        return back()->with('success', 'Galeri berhasil ditambahkan dengan ' . count($photoPaths) . ' file media (foto/video)!');
    }

    public function updateGaleri(Request $permintaan, $id) {
        $album = GaleriAlbum::findOrFail($id);
        
        $permintaan->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'images'       => 'nullable|array|max:10',
            'images.*'     => 'file|mimes:jpeg,png,jpg,webp,gif,mp4,webm,ogg,mov,avi,mkv|max:102400',
        ], [
            'images.max'     => 'Maksimal 10 file media (foto/video) yang dapat diunggah dalam satu album.',
            'images.*.max'   => 'File ke-:position maksimal berukuran 100 MB.',
            'images.*.file'  => 'File ke-:position bukan berupa berkas yang valid.',
            'images.*.mimes' => 'Format file ke-:position tidak didukung. Gunakan format foto (JPG, PNG, WEBP, GIF) atau video (MP4, WEBM, OGG, MOV).',
        ]);

        $currentPhotos = is_array($album->photos) ? $album->photos : [];

        // Tambah file media baru jika ada
        if ($permintaan->hasFile('images')) {
            $newFiles = $permintaan->file('images');
            if (count($currentPhotos) + count($newFiles) > 10) {
                return back()->withErrors(['images' => 'Total media dalam album ini melebihi batas maksimal 10 file.']);
            }
            foreach ($newFiles as $file) {
                $currentPhotos[] = FilebaseStorage::upload($file, 'pengunjung/galeri');
            }
        }

        $album->update([
            'title'       => $permintaan->title,
            'description' => $permintaan->description,
            'photos'      => $currentPhotos,
        ]);

        return back()->with('success', 'Galeri berhasil diperbarui!');
    }

    public function destroyGaleri($id) {
        $album = GaleriAlbum::findOrFail($id);
        $photos = is_array($album->photos) ? $album->photos : [];
        foreach ($photos as $photoPath) {
            FilebaseStorage::delete($photoPath);
        }
        $album->delete();
        return back()->with('success', 'Galeri berhasil dihapus!');
    }

    // Method baru untuk menghapus foto satuan di dalam album
    public function destroyPhoto($id, $index) {
        $album = GaleriAlbum::findOrFail($id);
        $photos = is_array($album->photos) ? $album->photos : [];

        if (isset($photos[$index])) {
            // Hapus file fisik dari Filebase / storage
            FilebaseStorage::delete($photos[$index]);

            // Hapus dari array
            unset($photos[$index]);
            
            // Re-index array agar kembali urut indeksnya (0, 1, 2, dst)
            $album->photos = array_values($photos);
            $album->save();

            return response()->json(['success' => true, 'message' => 'Foto berhasil dihapus.']);
        }

        return response()->json(['success' => false, 'message' => 'Foto tidak ditemukan.'], 404);
    }

    // Latar Beranda (disimpan ke tabel Konten)
    public function storeLatarBeranda(Request $permintaan) {
        $data = $permintaan->validate(['image_path' => 'required|image']);
        $path = FilebaseStorage::upload($permintaan->file('image_path'), 'pengunjung/beranda');
        $uniqueKey = 'home_bg_' . time() . '_' . rand(100, 999);
        Konten::create([
            'section'    => 'home_background',
            'key'        => $uniqueKey,
            'value'      => '',
            'type'       => 'image',
            'image_path' => $path,
        ]);
        return back()->with('success', 'Background ditambahkan!');
    }
    public function destroyLatarBeranda($id) {
        $bg = Konten::where('section', 'home_background')->where('id', $id)->first();
        if ($bg) {
            FilebaseStorage::delete($bg->image_path);
            $bg->delete();
        }
        return back()->with('success', 'Background dihapus!');
    }
}