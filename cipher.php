<?php
// 1. Logika PHP (Caesar Cipher)
function caesar_cipher($text, $key, $is_encrypt) {
    $result = "";
    
    // Pastikan key berupa angka bulat
    $key = (int)$key;
    // Jika dekripsi, balik arah pergeseran
    $shift = $is_encrypt ? $key : -$key;
    
    // Tangani modulo untuk angka negatif di PHP
    $shift = $shift % 26;
    if ($shift < 0) {
        $shift += 26;
    }

    // Iterasi setiap karakter dalam teks
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        
        // Validasi: hanya huruf yang digeser
        if (ctype_alpha($char)) {
            if (ctype_upper($char)) {
                // Huruf kapital (A-Z)
                $result .= chr(((ord($char) - 65 + $shift) % 26) + 65);
            } else {
                // Huruf kecil (a-z)
                $result .= chr(((ord($char) - 97 + $shift) % 26) + 97);
            }
        } else {
            // Biarkan spasi/angka/simbol seperti aslinya
            $result .= $char;
        }
    }
    return $result;
}

// 3. Nilai Plus (Vigenère Cipher)
function vigenere_cipher($text, $key, $is_encrypt) {
    $result = "";
    
    // Format key: hanya huruf, jadikan uppercase
    $key = strtoupper(preg_replace("/[^A-Za-z]/", "", $key));
    if (empty($key)) {
        return $text; // Fallback jika key kosong/tidak valid
    }
    
    $keyLen = strlen($key);
    $keyIndex = 0;

    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        
        if (ctype_alpha($char)) {
            // Hitung pergeseran berdasarkan karakter key saat ini
            $shift = ord($key[$keyIndex % $keyLen]) - 65;
            
            // Jika dekripsi, balik arah pergeseran
            if (!$is_encrypt) {
                $shift = 26 - $shift;
            }
            
            if (ctype_upper($char)) {
                $result .= chr(((ord($char) - 65 + $shift) % 26) + 65);
            } else {
                $result .= chr(((ord($char) - 97 + $shift) % 26) + 97);
            }
            // Indeks key hanya bertambah saat bertemu huruf
            $keyIndex++;
        } else {
            $result .= $char;
        }
    }
    return $result;
}

// Handle request form
$output = "";
$inputText = "";
$inputKey = "";
$algorithm = "caesar";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputText = $_POST['text'] ?? '';
    $inputKey = $_POST['key'] ?? '';
    $algorithm = $_POST['algorithm'] ?? 'caesar';
    $action = $_POST['action'] ?? 'encrypt';
    
    $is_encrypt = ($action === 'encrypt');

    if ($algorithm === 'vigenere') {
        $output = vigenere_cipher($inputText, $inputKey, $is_encrypt);
    } else {
        $output = caesar_cipher($inputText, $inputKey, $is_encrypt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kriptografi Klasik | Web App</title>
    <!-- Desain UI Modern dengan Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Desain Estetik: Dark Mode, Glassmorphism, & Gradients */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }
        
        body {
            /* Background gradient gelap yang elegan */
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .container {
            /* Efek Glassmorphism */
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 650px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease;
        }

        h1 {
            font-size: 2.25rem;
            margin-bottom: 0.5rem;
            text-align: center;
            /* Gradient Text */
            background: linear-gradient(to right, #38bdf8, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }
        
        p.subtitle {
            text-align: center;
            color: #94a3b8;
            margin-bottom: 2.5rem;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.6rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: #cbd5e1;
            letter-spacing: 0.025em;
        }

        textarea, input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 1rem 1.25rem;
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #f8fafc;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
            line-height: 1.5;
        }

        textarea:focus, input[type="text"]:focus, input[type="number"]:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
            background: rgba(15, 23, 42, 0.8);
        }

        .radio-group {
            display: flex;
            gap: 1.5rem;
            margin-top: 0.5rem;
            background: rgba(15, 23, 42, 0.3);
            padding: 1rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .radio-option input[type="radio"] {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #64748b;
            border-radius: 50%;
            outline: none;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .radio-option input[type="radio"]:checked {
            border-color: #a78bfa;
        }

        .radio-option input[type="radio"]:checked::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 10px;
            height: 10px;
            background-color: #a78bfa;
            border-radius: 50%;
        }
        
        .radio-option label {
            margin: 0;
            cursor: pointer;
            font-weight: 500;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        button {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        /* Tombol Enkripsi */
        button[value="encrypt"] {
            background: linear-gradient(135deg, #38bdf8 0%, #3b82f6 100%);
            color: white;
            box-shadow: 0 4px 14px 0 rgba(56, 189, 248, 0.39);
        }
        
        button[value="encrypt"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(56, 189, 248, 0.23);
        }

        /* Tombol Dekripsi */
        button[value="decrypt"] {
            background: rgba(255, 255, 255, 0.05);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        
        button[value="decrypt"]:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        button:active {
            transform: translateY(0);
        }

        .result-box {
            margin-top: 2.5rem;
            padding: 1.5rem;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 12px;
            animation: fadeIn 0.5s ease;
        }

        .result-box h3 {
            color: #34d399;
            margin-bottom: 0.75rem;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .result-text {
            word-break: break-word;
            line-height: 1.6;
            font-family: 'Courier New', Courier, monospace;
            font-size: 1.1rem;
            background: rgba(0,0,0,0.2);
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsivitas */
        @media (max-width: 500px) {
            .container { padding: 2rem 1.5rem; }
            .button-group { flex-direction: column; }
            .radio-group { flex-direction: column; gap: 1rem; }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Kripto Klasik</h1>
        <p class="subtitle">Amankan pesan Anda dengan algoritma enkripsi historis</p>

        <form method="POST" action="">
            <!-- Opsi Pilihan Algoritma -->
            <div class="form-group">
                <label>Pilih Algoritma</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" id="caesar" name="algorithm" value="caesar" <?php echo ($algorithm == 'caesar' || empty($algorithm)) ? 'checked' : ''; ?> onchange="updateKeyInput()">
                        <label for="caesar">Caesar Cipher</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="vigenere" name="algorithm" value="vigenere" <?php echo $algorithm == 'vigenere' ? 'checked' : ''; ?> onchange="updateKeyInput()">
                        <label for="vigenere">Vigenère Cipher (Nilai Plus)</label>
                    </div>
                </div>
            </div>

            <!-- Textarea Pesan -->
            <div class="form-group">
                <label for="text">Pesan (Plaintext / Ciphertext)</label>
                <textarea id="text" name="text" placeholder="Ketik pesan Anda di sini..." required><?php echo htmlspecialchars($inputText); ?></textarea>
            </div>

            <!-- Input Kunci -->
            <div class="form-group">
                <label id="key-label" for="key">Kunci (Pergeseran)</label>
                <input type="number" id="key" name="key" value="<?php echo htmlspecialchars($inputKey); ?>" placeholder="Contoh: 3" required>
            </div>

            <!-- Tombol Submit -->
            <div class="button-group">
                <button type="submit" name="action" value="encrypt">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Enkripsi
                </button>
                <button type="submit" name="action" value="decrypt">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                    Dekripsi
                </button>
            </div>
        </form>

        <!-- Hasil Output -->
        <?php if ($output !== ""): ?>
            <div class="result-box">
                <h3>
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Hasil <?php echo $is_encrypt ? 'Enkripsi' : 'Dekripsi'; ?>:
                </h3>
                <div class="result-text"><?php echo nl2br(htmlspecialchars($output)); ?></div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Script untuk Toggle Input Kunci secara dinamis -->
    <script>
        function updateKeyInput() {
            const algorithm = document.querySelector('input[name="algorithm"]:checked').value;
            const keyInput = document.getElementById('key');
            const keyLabel = document.getElementById('key-label');
            
            if (algorithm === 'caesar') {
                keyInput.type = 'number';
                keyInput.placeholder = 'Contoh: 3';
                keyLabel.innerText = 'Kunci (Pergeseran Angka)';
                // Validasi agar hanya bisa angka
                keyInput.removeAttribute('pattern');
            } else {
                keyInput.type = 'text';
                keyInput.placeholder = 'Contoh: RAHASIA';
                keyLabel.innerText = 'Kunci (Kata Kunci Vigenère)';
                // Validasi agar hanya huruf yang direkomendasikan
                keyInput.setAttribute('pattern', '[A-Za-z]+');
                keyInput.title = 'Hanya huruf A-Z yang diperbolehkan';
            }
        }
        
        // Eksekusi fungsi saat halaman dimuat pertama kali
        document.addEventListener('DOMContentLoaded', updateKeyInput);
    </script>
</body>
</html>
