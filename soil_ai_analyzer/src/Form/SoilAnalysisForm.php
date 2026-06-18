<?php

namespace Drupal\soil_ai_analyzer\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\file\Entity\File;

class SoilAnalysisForm extends FormBase {

  public function getFormId(): string {
    return 'soil_analysis_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {

    $image_url = $form_state->get('image_url');

    $current_date = date('d F Y');
$current_month = date('n');

if ($current_month >= 6 && $current_month <= 10) {
    $season = "KHARIF";
}
elseif ($current_month >= 11 || $current_month <= 4) {
    $season = "RABI";
}
else {
    $season = "ZAID";
}

    $form['#attached']['library'][] =
      'soil_ai_analyzer/soil_ui';

    $form['#prefix'] = '<div class="geosoil-app">';
    $form['#suffix'] = '</div>';

    $form['header'] = [
      '#markup' => '
        <div class="geosoil-header">
          <div class="geosoil-logo">🌱</div>
          <div>
            <h1>GeoSoil AI</h1>
            <p class="geosoil-tagline">AI-powered soil analysis &amp; crop recommendations</p>
          </div>
        </div>',
    ];

    $form['soil_image'] = [
      '#type' => 'managed_file',
      '#title' => $this->t('Upload Soil Image'),
      '#upload_location' => 'public://soil_images/',
      '#required' => TRUE,
      '#upload_validators' => [
        'file_validate_extensions' => ['jpg jpeg png']
      ],
      '#prefix' => '<div class="geosoil-upload-card"><div class="geosoil-card-header"><h2>Upload Soil Image</h2><p class="geosoil-subtitle">Use a clear, well-lit photo of the soil sample for the most accurate analysis.</p></div>',
      '#wrapper_attributes' => [
        'class' => ['geosoil-dropzone'],
      ],
    ];

    $form['location'] = [
    '#type' => 'fieldset',
    '#title' => $this->t('Location Information'),
    '#attributes' => [
        'class' => ['geosoil-meta-fieldset'],
    ],
    ];

    $form['location']['latitude'] = [
    '#type' => 'hidden',
    '#attributes' => [
        'id' => 'latitude'
    ]
];

    $form['location']['longitude'] = [
    '#type' => 'hidden',
    '#attributes' => [
        'id' => 'longitude'
    ]
];

    $form['location']['location_name'] = [
    '#type' => 'textfield',
    '#title' => $this->t('📍 Detected Location'),
    '#default_value' => '',
    '#attributes' => [
        'readonly' => 'readonly',
        'id' => 'location_name'
    ],
    '#wrapper_attributes' => [
        'class' => ['geosoil-meta-item'],
    ],
    '#prefix' => '<div class="geosoil-meta-strip">',
];

$form['location']['current_date'] = [
    '#type' => 'textfield',
    '#title' => $this->t('📅 Current Date'),
    '#default_value' => $current_date,
    '#attributes' => [
        'readonly' => 'readonly',
    ],
    '#wrapper_attributes' => [
        'class' => ['geosoil-meta-item'],
    ],
];

$form['location']['season'] = [
    '#type' => 'textfield',
    '#title' => $this->t('🌾 Current Crop Season'),
    '#default_value' => $season,
    '#attributes' => [
        'readonly' => 'readonly',
    ],
    '#wrapper_attributes' => [
        'class' => ['geosoil-meta-item'],
    ],
    '#suffix' => '</div></div>',
];


    
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Analyze Soil'),
      '#attributes' => [
        'id' => 'geosoil-analyze-btn',
      ],
      '#prefix' => '<div class="geosoil-submit-wrap" id="geosoil-submit-wrap">',
      '#suffix' => '</div>',
    ];

    $form['skeleton'] = [
      '#markup' => '
        <div id="geosoil-skeleton" class="geosoil-skeleton" aria-hidden="true">
          <h2 class="geosoil-results-heading"><span class="skeleton skeleton-line skeleton-line--lg" style="width:240px;display:inline-block;"></span></h2>
          <div class="geosoil-results-grid">
            <div class="geosoil-analysis-col">
              ' . str_repeat('
              <div class="geosoil-card geosoil-skeleton-card">
                <div class="skeleton skeleton-line skeleton-line--title" style="width:45%;"></div>
                <div class="skeleton skeleton-line" style="width:92%;"></div>
                <div class="skeleton skeleton-line" style="width:78%;"></div>
              </div>', 6) . '
            </div>
            <div class="geosoil-image-col">
              <div class="geosoil-card geosoil-skeleton-card">
                <div class="skeleton skeleton-line skeleton-line--title" style="width:60%;margin:0 auto 14px;"></div>
                <div class="skeleton skeleton-block" style="height:260px;"></div>
              </div>
            </div>
          </div>
        </div>',
    ];

    if ($analysis = $form_state->get('analysis_data')) {

      $crops = '';

      foreach ($analysis['suitable_crops'] as $crop) {
        $crops .= '<li>' . $crop . '</li>';
      }

      $recommendations = '';

      foreach ($analysis['recommendations'] as $rec) {
        $recommendations .= '<li>' . $rec . '</li>';
      }

      $recommended_crops = '';

      foreach ($analysis['recommended_crops'] as $crop){

      $recommended_crops .= '

        <li>

            <a href="#"

            class="crop-report-link geosoil-crop-chip"

            data-crop=\''.htmlspecialchars(json_encode($crop),ENT_QUOTES,'UTF-8').'\'
            
        >

        🌾 '.$crop['crop_name'].'

            </a>

        </li>

';

}

$avoid_crops = '';

foreach ($analysis['avoid_crops'] as $crop) {
    $avoid_crops .= '<li>' . htmlspecialchars($crop) . '</li>';
}

$fertilizers = '';

foreach ($analysis['fertilizer_recommendations'] as $fertilizer) {
    $fertilizers .= '<li>' . htmlspecialchars($fertilizer) . '</li>';
}

$form['result'] = [
'#markup' => '

<div class="geosoil-results" id="geosoil-results">

    <h2 class="geosoil-results-heading">🌱 AI Soil Analysis Report</h2>

    <div class="geosoil-results-grid">

        <div class="geosoil-analysis-col">

            <div class="geosoil-card">
                <h3>📍 Location</h3>
                <p>'.$analysis['location'].'</p>
            </div>

            <div class="geosoil-card">
                <h3>📅 Current Season</h3>
                <p>'.$analysis['season'].'</p>
            </div>

            <div class="geosoil-card">
                <h3>📌 Soil Type</h3>
                <p>'.$analysis['soil_type'].'</p>
            </div>

            <div class="geosoil-card">
                <h3>💚 Soil Health</h3>
                <p>'.$analysis['soil_health'].'</p>
            </div>

            <div class="geosoil-card">
                <h3>🌾 Recommended Crops</h3>
                <ul class="geosoil-crop-grid">'.$recommended_crops.'</ul>
            </div>

            <div class="geosoil-card">
                <h3>🚫 Crops to Avoid</h3>
                <ul class="geosoil-tag-list">'.$avoid_crops.'</ul>
            </div>

            <div class="geosoil-card">
                <h3>🧪 Fertilizer Recommendations</h3>
                <ul class="geosoil-list-check">'.$fertilizers.'</ul>
            </div>

            <div class="geosoil-card">
                <h3>📖 Why These Crops?</h3>
                <p>'.$analysis['reason'].'</p>
            </div>

            <div class="geosoil-card geosoil-card--warning">
                <h3>⚠ Analysis Limitations</h3>
                <p>'.$analysis['limitations'].'</p>
            </div>

        </div>

        <div class="geosoil-image-col">

            <div class="geosoil-card">

                <h3>Uploaded Soil Image</h3>

                <img src="'.$image_url.'" alt="Soil Image">

            </div>

        </div>

    </div>

</div>

<div id="cropReportModal" class="geosoil-modal">

    <div class="geosoil-modal-content">

        <button type="button" class="geosoil-modal-close close-modal" aria-label="Close">&times;</button>

        <h2 id="cropTitle">🌾 Crop Report</h2>

        <div id="cropReportBody">

            <div style="text-align:center;padding:40px;">

                Loading...

            </div>

        </div>

    </div>

</div>',
];
    }

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {

    $fid = $form_state->getValue('soil_image')[0];

    $file = File::load($fid);

    $file->setPermanent();
    $file->save();

    $latitude = $form_state->getValue('latitude');

    $longitude = $form_state->getValue('longitude');

    $location = $form_state->getValue('location_name');

    $current_date = date('d F Y');
$current_month = date('n');

if ($current_month >= 6 && $current_month <= 10) {
    $season = "KHARIF";
}
elseif ($current_month >= 11 || $current_month <= 4) {
    $season = "RABI";
}
else {
    $season = "ZAID";
}

    $image_url = \Drupal::service('file_url_generator')

    ->generateAbsoluteString($file->getFileUri());

    $form_state->set('image_url', $image_url);

    $image_path = \Drupal::service('file_system')
      ->realpath($file->getFileUri());

    $image_data = base64_encode(
      file_get_contents($image_path)
    );

    $mime_type = mime_content_type($image_path);

    //api key.....

    $api_key = getenv('GEMINI_API_KEY');

    $current_date = date('d F Y');

$text = "
You are an experienced agricultural soil scientist and agronomist.

Analyze the uploaded soil image together with the following contextual information.

Current Location:
$location

Coordinates:
Latitude: $latitude
Longitude: $longitude

Current Date:
$current_date

Current Agricultural Season:
$season

Your task is to:

1. Identify the most likely soil type.
2. Assess the overall soil health.
3. Recommend crops that are suitable for BOTH:
   - this soil
   - this location
   - the current agricultural season
4. Explain why those crops are suitable.
5. Mention crops that should be avoided in the current season if applicable.
6. Suggest Only Syngenta fertilizers and soil improvement recommendations.
7. Mention any limitations if the image alone is insufficient.

Return ONLY valid JSON.

{
  \"soil_type\": \"\",
  \"soil_health\": \"\",
  \"location\": \"\",
  \"season\": \"\",
  \"recommended_crops\": [

    {

      \"crop_name\":\"\",

      \"estimated_cost_per_acre\":\"\",

      \"estimated_yield_per_acre\":\"\",

      \"expected_market_price\":\"\",

      \"expected_revenue\":\"\",

      \"expected_profit\":\"\",

      \"roi\":\"\",

      \"reason\":\"\"

    }

  ],
  \"avoid_crops\": [],
  \"fertilizer_recommendations\": [],
  \"reason\": \"\",
  \"limitations\": \"\"
}
";

    $payload = [
    "contents" => [[
        "parts" => [
            [
                "text" => $text
            ],
            [
                "inline_data" => [
                    "mime_type" => $mime_type,
                    "data" => $image_data
                ]
            ]
        ]
    ]]
];

    // $url =
    //   "https://generativelanguage.googleapis.com/v1/models/gemini-3.5-flash:generateContent?key="
    //   . $api_key;

    // $ch = curl_init($url);

    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // curl_setopt($ch, CURLOPT_POST, true);

    // curl_setopt($ch, CURLOPT_HTTPHEADER, [
    //   'Content-Type: application/json'
    // ]);

    // curl_setopt(
    //   $ch,
    //   CURLOPT_POSTFIELDS,
    //   json_encode($payload)
    // );

    // $response = curl_exec($ch);

    // if (curl_errno($ch)) {

    //   \Drupal::messenger()->addError(
    //     curl_error($ch)
    //   );

    //   curl_close($ch);
    //   return;
    // }

    // curl_close($ch);

    // $result = json_decode($response, TRUE);

    // First try Gemini 3.5 Flash
$result = $this->callGemini(
    'gemini-3.5-flash',
    $payload,
    $api_key
);

// Automatic fallback
if (
    isset($result['error']) &&
    in_array(
        $result['error']['code'],
        [429,503]
    )
) {

     
    $result = $this->callGemini(
        'gemini-2.5-flash',
        $payload,
        $api_key
    );
}

   if (!isset($result['candidates'][0])) {

    echo "<pre>";
    print_r($result);
    echo "</pre>";
    exit;
    }

    $json_text =
      $result['candidates'][0]['content']['parts'][0]['text'];

    $json_text = trim($json_text);

    $json_text = str_replace(
      ['```json', '```'],
      '',
      $json_text
    );

    $analysis = json_decode($json_text, TRUE);

    if (!$analysis) {

      \Drupal::messenger()->addError(
        'Unable to parse Gemini response.'
      );

      return;
    }

    $form_state->set('analysis_data', $analysis);
    \Drupal::request()->getSession()->set('soil_analysis', $analysis);
    \Drupal::request()->getSession()->set('soil_context', [
    'location' => $location,
    'season' => $season,
    'date' => $current_date,
]);

    $form_state->setRebuild();
  }

  private function callGemini($model, $payload, $api_key)
{
    $url = "https://generativelanguage.googleapis.com/v1beta/models/" .
            $model .
            ":generateContent?key=" .
            $api_key;

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json'
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 60
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {

        curl_close($ch);

        return [
            'success' => false,
            'error' => curl_error($ch)
        ];
    }

    curl_close($ch);

    return json_decode($response, true);
}

}