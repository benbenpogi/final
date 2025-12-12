<?php
class Message {

    public static function valid($message) {
        self::render($message, 'valid');
    }

    public static function error($message) {
        self::render($message, 'error');
    }

    private static function render($message, $type) {
        echo "
        <style>
        .toast-message {
            position: fixed !important;
            top: 20px !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            padding: 16px 25px !important;
            border-radius: 8px !important;
            font-family: Arial, sans-serif !important;
            font-size: 15px !important;
            box-shadow: 0 4px 10px rgba(0,0,0,0.25) !important;
            opacity: 0;
            z-index: 99999 !important;
            animation: fadeIn 0.4s forwards, fadeOut 0.4s 3.6s forwards;
        }
        .toast-message.valid { background: #d4edda; color: #155724; border-left: 6px solid #28a745; }
        .toast-message.error { background: #f8d7da; color: #721c24; border-left: 6px solid #dc3545; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(-50%) translateY(-15px); }
            to   { opacity: 1; transform: translateX(-50%) translateY(0); }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to   { opacity: 0; }
        }
        </style>

        <div class='toast-message $type'>$message</div>

        <script>
        setTimeout(() => {
            const toast = document.querySelector('.toast-message.$type');
            if(toast) toast.remove();
        }, 4000);
        </script>
        ";
    }
}
?>
