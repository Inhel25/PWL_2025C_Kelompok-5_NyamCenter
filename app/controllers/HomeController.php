<?php
// app/controllers/HomeController.php - Controller Halaman Utama / Dashboard

class HomeController extends Controller {
    public function index() {
        $data['judul'] = 'NyamCenter - Sentra Kuliner Pujasera Modern';
        $data['activePage'] = 'home';
        
        return $this->view('home/index', $data, 'layouts/app');
    }

    public function favorit() {
        $data['judul'] = 'Menu Favorit - NyamCenter';
        $data['activePage'] = 'favorit';

        return $this->view('home/favorit', $data, 'layouts/app');
    }
}
