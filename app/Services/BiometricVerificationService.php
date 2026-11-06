<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class BiometricVerificationService
{
    /**
     * Verify identity match between MyKad document and live webcam selfie.
     *
     * @param string $icPath Absolute path to MyKad image file
     * @param string $selfiePath Absolute path to live webcam selfie image file
     * @return array
     */
    public function verify(string $icPath, string $selfiePath): array
    {
        $pythonBinary = config('services.ai.python_binary', 'py -3.12');
        $scriptPath = config('services.ai.verify_script', base_path('ai_services/verify_face.py'));
        $modelsDir = config('services.ai.models_dir', storage_path('app/ai_models'));

        // Handle binary command arguments for Windows (e.g. "py -3.12")
        $parts = explode(' ', $pythonBinary);
        $cmd = array_merge($parts, [
            $scriptPath,
            '--ic', $icPath,
            '--selfie', $selfiePath,
            '--models', $modelsDir,
        ]);

        try {
            $env = array_filter(array_merge($_ENV ?? [], $_SERVER ?? [], [
                'SYSTEMROOT' => getenv('SYSTEMROOT') ?: 'C:\\Windows',
                'PATH' => getenv('PATH') ?: '',
                'APPDATA' => getenv('APPDATA') ?: 'C:\\Users\\User\\AppData\\Roaming',
                'USERPROFILE' => getenv('USERPROFILE') ?: 'C:\\Users\\User',
            ]), 'is_string');

            $process = new Process($cmd, null, $env);
            $process->setTimeout(60);
            $process->run();

            $output = trim($process->getOutput());

            if (!$process->isSuccessful() && empty($output)) {
                Log::error('Face Verification Error: ' . $process->getErrorOutput());
                return [
                    'success' => false,
                    'matched' => false,
                    'confidence' => 0,
                    'message' => 'AI face verification engine encountered an execution error.',
                    'error' => $process->getErrorOutput(),
                ];
            }

            // Extract JSON from output in case of warning lines
            $jsonStart = strpos($output, '{');
            if ($jsonStart !== false) {
                $output = substr($output, $jsonStart);
            }

            $result = json_decode($output, true);

            if (!is_array($result)) {
                Log::error('Invalid Face Verification JSON Output: ' . $output);
                return [
                    'success' => false,
                    'matched' => false,
                    'confidence' => 0,
                    'message' => 'Unable to parse AI verification output.',
                ];
            }

            return $result;

        } catch (\Throwable $e) {
            Log::error('Biometric Verification Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'matched' => false,
                'confidence' => 0,
                'message' => 'Server exception during biometric processing: ' . $e->getMessage(),
            ];
        }
    }
}
