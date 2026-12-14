<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Throwable;

#[Fillable(['key', 'value'])]
class SiteSetting extends Model
{
    public static function defaults(): array
    {
        return [
            'site_name' => 'Traveler',
            'site_logo_url' => '',
            'site_favicon_url' => '',
            'default_locale' => 'en',
            'show_demo_login' => '1',
            'site_tagline' => 'Curated Luxury & Eco Journeys Across Bangladesh',
            'template_theme' => 'emerald-editorial',
            'front_primary_color' => '#059669',
            'front_bg_color' => '#fafaf9',
            'front_header_color' => '#ffffff',
            'front_text_color' => '#1e293b',
            'front_font_family' => 'Plus Jakarta Sans',
            'front_font_size' => '16',
            'admin_sidebar_color' => '#ffffff',
            'admin_sidebar_text_color' => '#1e293b',
            'admin_bg_color' => '#f8fafc',
            'admin_header_color' => '#ffffff',
            'admin_text_color' => '#0f172a',
            'admin_font_family' => 'Plus Jakarta Sans',
            'admin_font_size' => '17',
            'contact_email' => 'concierge@traveler.test',
            'contact_phone' => '+880 1700-000000',
            'contact_address' => 'House 24, Road 11, Banani, Dhaka 1213',
            'whatsapp_number' => '+8801700000000',
            'currency_symbol' => '৳',
            'banner_enabled' => '1',
            'banner_badge' => 'Season Highlight · Winter 2026',
            'banner_title' => 'Above the clouds in Sajek, or sunset sails in Cox\'s Bazar.',
            'banner_subtitle' => 'Handcrafted itineraries, verified eco-resorts, transparent pricing, and 24/7 concierge support for effortless travel.',
            'banner_image_url' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1400&q=85',
            'banner_cta_text' => 'Explore Curated Tours',
            'banner_cta_url' => '#packages',
            'airplane_enabled' => '1',
            'airplane_vehicle' => 'jet',
            'airplane_count' => '1',
            'airplane_speed' => '45',
            'airplane_size' => 'md',
            'airplane_path' => 'random',
            'airplane_color' => '#059669',
            'airplane_accent_color' => '#0f172a',
            'airplane_wing_dot_enabled' => '1',
            'airplane_wing_dot_color' => '#f59e0b',
            'airplane_trail' => '1',
            'mobile_airplane_enabled' => '1',
            'mobile_airplane_vehicle' => 'jet',
            'mobile_airplane_count' => '1',
            'mobile_airplane_speed' => '45',
            'mobile_airplane_size' => 'md',
            'mobile_airplane_path' => 'random',
            'mobile_airplane_color' => '#059669',
            'mobile_airplane_accent_color' => '#0f172a',
            'mobile_airplane_wing_dot_enabled' => '1',
            'mobile_airplane_wing_dot_color' => '#f59e0b',
            'mobile_airplane_trail' => '1',
            'mobile_app_apk_url' => '',
            'mobile_app_apk_name' => '',
            'mobile_app_apk_size' => '',
            'sec_show_events' => '1',
            'sec_show_offers' => '1',
            'sec_show_destinations' => '1',
            'sec_show_packages' => '1',
            'sec_show_reviews' => '1',
            'sec_show_newsletter' => '1',
            'sec_show_faq' => '1',
            'sec_show_contact' => '1',
            'privacy_policy_html' => '<h2>Privacy Policy</h2><p>At Traveler, we respect your privacy. We collect only the essential contact and booking details required to confirm your tours, send trip notices, and provide 24/7 concierge support. We never sell or share your personal data with unauthorized third parties.</p><h3>Data Security</h3><p>All account credentials and booking records are stored securely. You may update your profile or request data removal anytime by contacting our concierge.</p>',
            'cancel_tier1_days' => '7',
            'cancel_tier1_percent' => '90',
            'cancel_tier2_days' => '3',
            'cancel_tier2_percent' => '50',
            'cancel_tier3_percent' => '0',
            'terms_conditions_html' => '<h2>Terms &amp; Conditions</h2><p>By booking a tour event through Traveler, you agree to provide accurate traveler information and follow local safety guidelines during expeditions.</p><h3>Cancellations &amp; Refunds</h3><ul><li>Cancellations 7+ days before departure are eligible for up to 90% refund.</li><li>Cancellations 3–6 days before departure are eligible for up to 50% refund.</li><li>Cancellations less than 3 days before departure are eligible for 0% refund.</li></ul>',
            'footer_about' => 'Traveler crafts serene, transparent, and unforgettable journeys across Bangladesh with local experts and concierge care.',
        ];
    }

    public static function getMap(): array
    {
        $defaults = self::defaults();

        try {
            $rows = self::query()->pluck('value', 'key')->toArray();
            foreach ($rows as $key => $val) {
                if ($val === null) {
                    unset($rows[$key]);
                }
            }
            $merged = array_merge($defaults, $rows);
            foreach (['template_theme', 'default_locale', 'airplane_vehicle', 'airplane_count', 'airplane_speed', 'airplane_size', 'airplane_path', 'airplane_color', 'airplane_accent_color', 'airplane_wing_dot_color', 'mobile_airplane_vehicle', 'mobile_airplane_count', 'mobile_airplane_speed', 'mobile_airplane_size', 'mobile_airplane_path', 'mobile_airplane_color', 'mobile_airplane_accent_color', 'mobile_airplane_wing_dot_color', 'currency_symbol'] as $requiredKey) {
                if (trim((string) ($merged[$requiredKey] ?? '')) === '') {
                    $merged[$requiredKey] = $defaults[$requiredKey];
                }
            }

            return $merged;
        } catch (Throwable) {
            return $defaults;
        }
    }

    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            self::query()->updateOrCreate(
                ['key' => (string) $key],
                ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) ($value ?? '')]
            );
        }
    }
}
