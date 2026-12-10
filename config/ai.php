<?php

// Keep the Gemini key outside the repository. Configure it in the web-server
// environment, for example: GEMINI_API_KEY=...
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');
define('GEMINI_MODEL', getenv('GEMINI_MODEL') ?: 'gemini-3.5-flash-lite');
define('GEMINI_CA_BUNDLE', getenv('GEMINI_CA_BUNDLE') ?: (getenv('CURL_CA_BUNDLE') ?: (ini_get('curl.cainfo') ?: '')));
define('AI_DEFAULT_BATCH_SIZE', max(1, min(10, (int)(getenv('AI_BATCH_SIZE') ?: 5))));
define('AI_MAX_QUESTIONS_PER_RUN', max(1, min(100, (int)(getenv('AI_MAX_QUESTIONS_PER_RUN') ?: 50))));
