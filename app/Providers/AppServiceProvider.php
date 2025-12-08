<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 定義 @css 指令：用於載入 CSS 檔案
        // 使用方式：@css('bootstrap.min.css') 或 @css('main.css?v=20250930')
        // 會生成 <link rel="stylesheet" href="{{ asset('css/檔案名') }}">
        Blade::directive('css', function ($expression) {
            $file = trim($expression, "'\"");
            // 處理查詢參數（如 ?v=20250930）
            $parts = explode('?', $file);
            $filename = $parts[0];
            $query = isset($parts[1]) ? '?' . $parts[1] : '';
            return "<?php echo '<link rel=\"stylesheet\" href=\"' . asset('css/{$filename}') . '{$query}\">'; ?>";
        });

        // 定義 @js 指令：用於載入 JavaScript 檔案
        // 使用方式：@js('jquery.min.js') 會生成 <script src="{{ asset('js/jquery.min.js') }}"></script>
        Blade::directive('js', function ($expression) {
            $file = trim($expression, "'\"");
            // 處理查詢參數（如 ?v=20250930）
            $parts = explode('?', $file);
            $filename = $parts[0];
            $query = isset($parts[1]) ? '?' . $parts[1] : '';
            return "<?php echo '<script src=\"' . asset('js/{$filename}') . '{$query}\"></script>'; ?>";
        });

        // 定義 @img 指令：用於載入圖片檔案
        // 使用方式：@img('logo.png') 會生成 {{ asset('img/logo.png') }}
        Blade::directive('img', function ($expression) {
            $file = trim($expression, "'\"");
            // 處理查詢參數（如 ?v=20250930）
            $parts = explode('?', $file);
            $filename = $parts[0];
            $query = isset($parts[1]) ? '?' . $parts[1] : '';
            return "<?php echo asset('img/{$filename}') . '{$query}'; ?>";
        });
    }
}
