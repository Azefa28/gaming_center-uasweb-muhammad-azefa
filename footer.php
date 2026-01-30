<footer>
        <div class="footer-content" style="display: flex; justify-content: space-around; flex-wrap: wrap; text-align: left; max-width: 1200px; margin: 0 auto; padding: 20px;">
            <div class="footer-section">
                <h3 style="color: var(--primary);">Gaming Center Azefa</h3>
                <p>Toko peralatan gaming terlengkap dengan harga terbaik.</p>
            </div>
            <div class="footer-section">
                <h3 style="color: var(--primary);">Kontak</h3>
                <p><i class="fas fa-phone"></i> (021) 1234-5678</p>
            </div>
        </div>
        <div class="copyright" style="text-align: center; padding: 20px; border-top: 1px solid #333; background: #111; color: #999;">
            &copy; <?php echo date("Y"); ?> Blue Center Rafli. All rights reserved.
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        // Masukkan seluruh logika JavaScript (cart, openPage, addCart, dll) di sini
        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        
        function openPage(page) {
            document.querySelectorAll('.page').forEach(e => e.style.display = 'none');
            document.getElementById(page).style.display = 'block';
            document.querySelectorAll('nav button').forEach(btn => btn.classList.remove('active'));
            document.getElementById(page + 'Btn').classList.add('active');
        }
        
        // ... (Fungsi JS lainnya dari kode original Anda) ...
    </script>
</body>
</html>