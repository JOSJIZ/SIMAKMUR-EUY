<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
// CRUD Kategori
$routes->get('kategori', 'KategoriController::index');
$routes->post('kategori', 'KategoriController::store');
$routes->put('kategori/(:num)', 'KategoriController::update/$1');
$routes->delete('kategori/(:num)', 'KategoriController::delete/$1');

// CRUD Harga Komoditas
$routes->get('harga-komoditas', 'HargaKomoditasController::index');
$routes->post('harga-komoditas', 'HargaKomoditasController::store');
$routes->put('harga-komoditas/(:num)', 'HargaKomoditasController::update/$1');
$routes->delete('harga-komoditas/(:num)', 'HargaKomoditasController::delete/$1');

// CRUD Hasil Panen
$routes->get('hasil-panen', 'HasilPanenController::index');
$routes->post('hasil-panen', 'HasilPanenController::store');
$routes->put('hasil-panen/(:num)', 'HasilPanenController::update/$1');
$routes->delete('hasil-panen/(:num)', 'HasilPanenController::delete/$1');

// CRUD Penjualan
$routes->get('penjualan', 'PenjualanController::index');
$routes->post('penjualan', 'PenjualanController::store');
$routes->put('penjualan/(:num)', 'PenjualanController::update/$1');
$routes->delete('penjualan/(:num)', 'PenjualanController::delete/$1');

// CRUD Distribusi Saprotan
$routes->get('distribusi-saprotan', 'DistribusiSaprotanController::index');
$routes->post('distribusi-saprotan', 'DistribusiSaprotanController::store');
$routes->put('distribusi-saprotan/(:num)', 'DistribusiSaprotanController::update/$1');
$routes->delete('distribusi-saprotan/(:num)', 'DistribusiSaprotanController::delete/$1');

// CRUD Pengajuan Pupuk
$routes->get('pengajuan-pupuk', 'PengajuanPupukController::index');
$routes->post('pengajuan-pupuk', 'PengajuanPupukController::store');
$routes->put('pengajuan-pupuk/(:num)', 'PengajuanPupukController::update/$1');
$routes->get('pengajuan-pupuk/(:num)/dokumen', 'PengajuanPupukController::document/$1');
$routes->delete('pengajuan-pupuk/(:num)', 'PengajuanPupukController::delete/$1');

// CRUD Produk
$routes->get('produk', 'ProdukController::index');
$routes->post('produk', 'ProdukController::store');
$routes->put('produk/(:num)', 'ProdukController::update/$1');
$routes->delete('produk/(:num)', 'ProdukController::delete/$1');

// CRUD Petani
$routes->get('petani', 'PetaniController::index');
$routes->get('petani/count', 'PetaniController::count');
$routes->post('petani', 'PetaniController::store');
$routes->put('petani/(:num)', 'PetaniController::update/$1');
$routes->delete('petani/(:num)', 'PetaniController::delete/$1');
$routes->post('admin/anggota', 'PetaniController::storeByAdmin');

// CRUD User
$routes->get('users', 'UserController::index');
$routes->post('users', 'UserController::store');
$routes->put('users/(:num)', 'UserController::update/$1');
$routes->delete('users/(:num)', 'UserController::delete/$1');

// AUTHENTICATION
$routes->post('register', 'AuthController::register');
$routes->post('login', 'AuthController::login');
$routes->get('me', 'AuthController::me');
$routes->post('logout', 'AuthController::logout');
$routes->get('aktivitas-terkini', 'AktivitasController::index');
$routes->get('laporan-ringkasan', 'LaporanController::summary');
$routes->post('akun/nonaktifkan', 'AuthController::deactivateAccount');
$routes->get('profile/me', 'AuthController::profile');
$routes->put('profile/me', 'AuthController::updateProfile');
$routes->delete('account/me', 'AuthController::deleteAccount');
