<?php
/**
 * Utility Functions
 */
class Utils
{

    /**
     * Sanitize input data
     */
    public static function sanitize($data)
    {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Format date
     */
    public static function formatDate($date, $format = 'Y-m-d H:i:s')
    {
        if (empty($date))
            return '';
        $dt = new DateTime($date);
        return $dt->format($format);
    }

    /**
     * Format number
     */
    public static function formatNumber($number, $decimals = 2)
    {
        return number_format($number, $decimals);
    }

    /**
     * Generate random string
     */
    public static function generateRandomString($length = 10)
    {
        return bin2hex(random_bytes($length / 2));
    }

    /**
     * Redirect
     */
    public static function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * JSON response
     */
    public static function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Success response
     */
    public static function successResponse($message, $data = null)
    {
        self::jsonResponse([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    /**
     * Error response
     */
    public static function errorResponse($message, $statusCode = 400)
    {
        self::jsonResponse([
            'success' => false,
            'message' => $message
        ], $statusCode);
    }

    /**
     * Pagination helper
     */
    public static function paginate($totalItems, $currentPage = 1, $itemsPerPage = ITEMS_PER_PAGE)
    {
        $totalPages = ceil($totalItems / $itemsPerPage);
        $currentPage = max(1, min($currentPage, $totalPages));
        $offset = ($currentPage - 1) * $itemsPerPage;

        return [
            'total_items' => $totalItems,
            'total_pages' => $totalPages,
            'current_page' => $currentPage,
            'items_per_page' => $itemsPerPage,
            'offset' => $offset,
            'has_previous' => $currentPage > 1,
            'has_next' => $currentPage < $totalPages
        ];
    }

    /**
     * File upload handler
     */
    public static function uploadFile($file, $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'])
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new Exception('Invalid file upload');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Upload failed with error code: ' . $file['error']);
        }

        if ($file['size'] > MAX_FILE_SIZE) {
            throw new Exception('File size exceeds maximum allowed size');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, $allowedTypes)) {
            throw new Exception('Invalid file type');
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = self::generateRandomString(20) . '.' . $extension;
        $destination = UPLOAD_DIR . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception('Failed to move uploaded file');
        }

        return $filename;
    }

    /**
     * Generate barcode number
     */
    public static function generateBarcode($prefix = 'WMS')
    {
        return $prefix . date('Ymd') . self::generateRandomString(8);
    }

    /**
     * Calculate ABC classification
     */
    public static function calculateABCClassification($value, $totalValue)
    {
        $percentage = ($value / $totalValue) * 100;

        if ($percentage >= 80) {
            return 'A';
        } elseif ($percentage >= 15) {
            return 'B';
        } else {
            return 'C';
        }
    }

    /**
     * Escape for CSV
     */
    public static function escapeCSV($value)
    {
        if (strpos($value, ',') !== false || strpos($value, '"') !== false || strpos($value, "\n") !== false) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }

    /**
     * Export to CSV
     */
    public static function exportToCSV($filename, $headers, $data)
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);

        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        fclose($output);
        exit;
    }
}
