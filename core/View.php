<?php
final class View
{
    public static function render(string $view, array $data=[]): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../' . $view . '.php';
        if (!is_file($viewFile)) throw new RuntimeException("View not found: {$view}");
        include __DIR__ . '/../modules/_layout/header.php';
        include $viewFile;
        include __DIR__ . '/../modules/_layout/footer.php';
    }
}
