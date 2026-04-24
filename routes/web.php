<?php

use App\Category;
use App\Absensis;
use App\Gold;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Http\Request;

Route::get('/', function () {
    if (auth()->user()) {
        return redirect(route('home'));
    } else {
        $data = Category::whereNotNull('image')->where('image','!=','')
            ->inRandomOrder()
            ->paginate(10);

        return view('pages.login',compact('data'));
    }
})->name('welcome');
Route::get('/produk/{kategori}', function ($kategori)
{
    $produk = Category::where('name', 'like', '%' . $kategori . '%')->paginate(2);

    return response()->json($produk->map(function ($item) {
        return [
            'name' => $item->name,
            'gambar' => 'https://emas.tokomumtaza.com/img/' . $item->image // pastikan path benar
        ];
    }));
});

Route::get('/code', function () {
    // Query ke database dengan menggunakan Eloquent
    // return 'sini';
    return $data = Category::get();

    // Fungsi untuk mengekstrak detail produk
    // function extractDetails($product)
    // {
    //     // Extract barcode from Nama_Produk
    //     preg_match('/-?\s*([A-Z0-9]+)$/', $product['Nama_Produk'], $barcodeMatches);
    //     $barcode = trim($barcodeMatches[1] ?? '');

    //     // Extract weight from Deskripsi_Produk
    //     preg_match('/berat\s*:\s*([\d\.,]+)\s*(gram|Gram)/i', $product['Deskripsi_Produk'], $weightMatches);
    //     $weight = $weightMatches[1] ?? '';

    //     // Extract purity from Deskripsi_Produk
    //     preg_match('/emas\s*:\s*(\d+)\s*K/i', $product['Deskripsi_Produk'], $purityMatches);
    //     $purity = $purityMatches[1] ?? '';

    //     return [
    //         'barcode' => $barcode,
    //         'weight' => $weight,
    //         'purity' => $purity
    //     ];
    // }

    // // Looping melalui setiap produk
    // foreach ($data as $product) {
    //     // Panggil fungsi extractDetails untuk mendapatkan detail
    //     $details = extractDetails($product->toArray());

    //     // Jika detail berhasil diekstrak, tetapkan ke properti objek
    //     if ($details) {
    //         $product->barcode = $details['barcode'] ?? '';
    //         $product->weight = $details['weight'] ?? '';
    //         $product->purity = $details['purity'] ?? '';
    //     }
    // }

    // // Kembalikan data yang telah dimodifikasi
    // return $data;
});


Auth::routes(['register' => false]);
Route::get('/detail/{kategori}', function ($kategori) {
    // Ambil data dari database sesuai kategori
    $data = Category::where('name', 'like', '%' . $kategori . '%')
        ->whereNotNull('image')
        ->where('image', '!=', 'placeholder.png')
        ->where('image', '!=', '')
        ->paginate(4);

    // $data = Category::where('kategori', $kategori)->get();
    return view('pages.detail', compact('kategori', 'data'));
})->name('detail.search');
Route::middleware(['auth'])->group(function () {
    Route::post('/checkin', 'AbsenController@checkin')->name('absen.check-in');
    Route::get('/absen', 'AbsenController@index')->name('absen');
    Route::post('/check-out', 'AbsenController@checkout')->name('absen.check-out');
    Route::get('/absen-location/{id}', 'AbsenController@location')->name('absen.location');
    Route::post('/absen/search', 'AbsenController@search')->name('absen.search');

    Route::get('/home', 'HomeController@index')->name('home');
    // Route::get('/code', function () {
    //     // return 'sini';
    //     // return Category::where('cetakanke', 10)->count();
    //     $Category = Category::where('cetakanke', 10)
    //         ->get(['id', 'status', 'image', 'created_at', 'code', 'name', 'berat', 'level', 'karat', 'pattern_id', 'karat', 'kadar', 'codebaru', 'warna', 'cetakanke']);
    //     // // foreach ($Category as $key => $value) {
    //     // //     if ($value->name == "EXTENSION") {
    //     // //         $value->name = 'ANTING';
    //     // //     }
    //     // //     $value->update();
    //     // // }
    //     // foreach ($Category as $key => $value) {
    //     //     $words = explode(' ', $value->name);

    //     //     // Mengambil huruf pertama dari setiap kata
    //     //     $firstLetters = array_map(function ($word) {
    //     //         return substr($word, 0, 1);
    //     //     }, $words);
    //     //     // $maxIdCategory = Category::where('name', $value->name)->max('id');
    //     //     // Menggabungkan hasil menjadi string baru
    //     //     $result = implode('', $firstLetters);
    //     //     $value->codebaru = $result . str_replace("K", "", $value->karat) . $value->id;
    //     //     $value->update();
    //     // }

    //     // return $Category = Category::where('cetakanke', 10)->get(['id', 'status', 'image', 'created_at', 'code', 'name', 'berat', 'level', 'karat', 'pattern_id', 'karat', 'kadar', 'codebaru', 'warna', 'cetakanke'])->groupBy('name');
    //     return view('barcode', compact('Category'));

    //     // return $nonUniqueCodebarus = Category::select('codebaru', DB::raw('COUNT(codebaru) as count'))
    //     //     ->groupBy('codebaru')
    //     //     ->having('count', '>', 1)
    //     //     ->get();
    // });

    Route::get('/nota/{id}', 'NotaController@generate')->name('nota');
    Route::post('/change-password', 'UserController@change')->name('change.password');
    Route::get('/user', 'UserController@index')->name('user');
    Route::post('/user', 'UserController@create')->name('user.create');
    Route::post('/memberuser', 'UserController@Membercreate')->name('user.Membercreate');
    Route::get('/user/{Id}', 'UserController@delete')->name('user.delete');
    Route::post('/user/{Id}', 'UserController@update')->name('user.update');

    Route::get('/config', 'ConfigController@index')->name('config');

    Route::get('/category', 'CategoryController@index')->name('category');
    Route::get('/get-data-emas', 'CategoryController@getData')->name('category');
    Route::get('/get-data-order', 'CategoryController@getData2')->name('category2');
    Route::get('/get-data-member', 'UserController@getDataMember')->name('member1');
    Route::post('/category', 'CategoryController@create')->name('category.create');
    Route::get('/category/{Id}', 'CategoryController@delete')->name('category.delete');
    Route::post('/category/{Id}', 'CategoryController@update')->name('category.update');
    Route::get('/data/{Id}', 'CategoryController@data');
    Route::get('/data2/{Id}', 'CategoryController@data2');
    Route::get('/absen/{Code}', 'CategoryController@absen');

    Route::get('/type', 'TypeController@index')->name('type');
    Route::post('/type', 'TypeController@create')->name('type.create');
    Route::get('/type/{Id}', 'TypeController@delete')->name('type.delete');
    Route::post('/type/{Id}', 'TypeController@update')->name('type.update');

    Route::get('/finance', 'FinanceController@index')->name('finance');
    Route::post('/finance', 'FinanceController@create')->name('finance.create');
    Route::get('/finance/{Id}', 'FinanceController@delete')->name('finance.delete');
    Route::post('/finance/{Id}', 'FinanceController@update')->name('finance.update');

    Route::get('/pattern', 'PatternController@index')->name('pattern');
    Route::post('/pattern', 'PatternController@create')->name('pattern.create');
    Route::get('/pattern/{Id}', 'PatternController@delete')->name('pattern.delete');
    Route::post('/pattern/{Id}', 'PatternController@update')->name('pattern.update');

    Route::get('/mutasi', 'MutasiController@index')->name('mutasi');
    Route::post('/update/{id}', 'CategoryController@update2');
    Route::post('/update3/{id}', 'CategoryController@update3');

    Route::get('/mutasi2', 'MutasiController@index2')->name('mutasi2');
    Route::get('/mutasi3', 'MutasiController@index3')->name('mutasi3');
    Route::get('/mutasi4', 'MutasiController@index4')->name('mutasi4');
    Route::get('/absenemas', 'MutasiController@absen')->name('category.absen');

    Route::get('/cashier', 'CashierController@index')->name('cashier');
    Route::get('/kulakan', 'CashierController@kulakan')->name('kulakan');
    Route::post('/kulakan', 'CashierController@kulakancreate')->name('kulakan.create');
    Route::PUT('/kulakan/{id}', 'CashierController@kulakanupdate')->name('kulakan.update');
    Route::get('/kulakan/{id}', 'CashierController@kulakandelete')->name('kulakan.delete');
    Route::get('/cashier2', 'Cashier2Controller@index')->name('cashier2');
    Route::post('/cashier', 'CashierController@create')->name('cashier.create');
    Route::get('/cashier/delete/{id}', 'CashierController@destroy')->name('cashier.delete');

    Route::get('/report', 'ReportController@index')->name('report');
    Route::get('/report/day', 'ReportController@day')->name('report.day');
    Route::post('/report/search', 'ReportController@search')->name('report.search');
    Route::post('/order/print', 'ReportController@print')->name('order.print');

    Route::get('kirim-email', 'MailController@index');
    Route::get('gold', function () {
        $gold = Gold::where('tipe', 'logam mulia')->get();
        return $gold;
    });


    Route::get('ocr', function () {
        echo (new TesseractOCR(public_path('hello.png')))
            ->run();
        // $text = OCR::scan();
        // echo $text;
    });
});


Route::get('update-gold', function () {
    // $categoriess = Category::where('status', 'ADA')->get();
    // $Category = Category::where('status', 'ADA')->whereIn('code', 'LIKE', ["A710", "A753", "A628", "A393", "A129", "A404", "A816", "A453", "A746", "A702", "A936", "A942", "A392", "A622", "A491", "A799", "A924", "A989", "A819", "A652", "A988", "A646", "A839", "A422", "A825", "A376", "A430", "A599", "A611", "A704", "A848", "A800", "A480", "A762", "A476", "A618", "A429", "A658", "A754", "A854", "A520", "A629", "A655", "A391", "A909", "A676", "B947", "A108", "A548", "A431", "A141", "B956", "A786", "A634", "B965", "A132", "A136", "A649", "A370", "A142", "A512", "A104", "A768", "A811", "A117", "A127", "A547", "A347", "A700", "A984", "A698", "A398", "A736", "A454", "A382", "B983", "B992", "A503", "A368", "A361", "A357", "A363", "A354", "A659", "A729", "A116", "A776", "A740", "A409", "A445", "A713", "A472", "A850", "A751", "A785", "A767", "A742", "A591", "A566", "A602", "A686", "A539", "A530", "A449", "A564", "A810", "A394", "A891", "A411", "A883", "A521", "A882", "A856", "A608", "B893", "A350", "A801", "A118", "A891", "A440", "A582", "A377", "A370", "A631", "A625", "A722", "A474", "A821", "A951", "A575", "A827", "A650", "A641", "A829", "A720", "A621", "A910", "A926", "A461", "A789", "A407", "A973", "A795", "A488", "A570", "A812", "A668", "A963", "A758", "A793", "A561", "A964", "A120", "A961", "A708", "A943", "A470", "A718", "A977", "A935", "A759", "A927", "A953", "A375", "A483", "A123", "A757", "A908", "A119", "A121", "A933", "A814", "A126", "A124", "A969", "B974", "A131", "A967", "B929", "B920", "B902", "A336", "A344", "A339", "A338", "A133", "A345", "A784", "A673", "A916", "A717", "A918", "A653", "A954", "A636", "A600", "A712", "A917", "A926", "A945", "A820", "A697", "A987", "A771", "A934", "A965", "A545", "A946", "A456", "A893", "A955", "A479", "A792", "A944", "A574", "A400", "A874", "A864", "A873", "A387", "A348", "B938", "A691", "A486", "A899", "A900", "A396", "A128", "A383", "A651", "A425", "A498", "A642", "A744", "A892", "A378", "A980", "A598", "A619", "A531", "A137", "A513", "A468", "A576", "A540", "A986", "A663", "A130", "A139", "A432", "A551", "A567", "A940", "A956", "A939", "A138", "A581", "A493", "A484", "A437", "A565", "A358", "A502", "A959", "A998", "A928", "A805", "A381", "A970", "A473", "A747", "A644", "A369", "A836", "A919", "A639", "B911", "A587", "A894", "A895", "A571", "A898", "A958", "A624", "A833", "A395", "A907", "A837", "A112", "A366", "A761", "A102", "A115", "A443", "A607", "A584", "A105", "A101", "A125", "A481", "A797", "A114", "A743", "A434", "A352", "A773", "A741", "A509", "A549", "A122", "A593", "A419", "A135", "A972"])->count();
    // return $categoriess;
});

Route::get('/ambil-data-emas/matakukudaa123', function () {
    $Categories = Category::where('status', 'ADA')->get();
    return $Categories;
});





// routes/web.php
Route::get('/absensi/{nama}', function ($nama)
    {
        return view('absen', compact('nama'));
    });

Route::get('/buatqr', function () {
    return view('buatqr');
});

Route::post('/absensi/{nama}', function (Request $request, $nama)
    {
        Absensis::Create(
            ['nama' => $nama],
            ['status' => 'Hadir']
        );

        return back()->with('success', "Tamu $nama berhasil dicatat hadir ✅");
    })->name('absen.store');
