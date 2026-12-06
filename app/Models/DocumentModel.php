<?php
namespace App\Models;

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class DocumentModel {
    private static function extractText($element): string {
        $text = '';
        
        if (method_exists($element, 'getText')) {
            $text .= $element->getText();
        }
        
        if (method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $child) {
                $text .= self::extractText($child);
            }
        }
        
        return $text;
    }
    
    public static function readContent(string $filePath): string {
        if (!file_exists($filePath)) {
            return '';
        }
        
        try {
            $phpWord = IOFactory::load($filePath);
            $content = '';
            
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    $content .= self::extractText($element) . "\n";
                }
            }
            
            return $content;
        } catch (\Exception $e) {
            error_log("Ошибка чтения docx: " . $e->getMessage());
            return '';
        }
    }
    
    public static function saveContent(string $filePath, string $content): bool {
        try {
            $phpWord = new PhpWord();
            $section = $phpWord->addSection();

            $lines = explode("\n", $content);
            foreach ($lines as $line) {
                $section->addText($line);
            }
            
            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($filePath);
            return true;
        } catch (\Exception $e) {
            error_log("Ошибка сохранения docx: " . $e->getMessage());
            return false;
        }
    }
}