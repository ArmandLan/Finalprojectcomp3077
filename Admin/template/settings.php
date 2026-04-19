<?php
/**
 * SoleMate - Template Settings
 * Allows admin to switch between themes and customize colors
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

requireAdmin();

$page_title = 'Template Settings - SoleMate';
$conn = getConnection();

// Get current settings
$settings = [];
$stmt = $conn->query("SELECT setting_key, setting_value FROM site_settings WHERE category = 'appearance'");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$current_theme = $settings['template_theme'] ?? 'light';
$primary_color = $settings['primary_color'] ?? '#3b82f6';
$secondary_color = $settings['secondary_color'] ?? '#1e293b';
$accent_color = $settings['accent_color'] ?? '#f97316';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $theme = $_POST['theme'] ?? 'light';
    $primary = $_POST['primary_color'] ?? '#3b82f6';
    $secondary = $_POST['secondary_color'] ?? '#1e293b';
    $accent = $_POST['accent_color'] ?? '#f97316';
    
    // Update database
    $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'template_theme'");
    $stmt->execute([$theme]);
    
    $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'primary_color'");
    $stmt->execute([$primary]);
    
    $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'secondary_color'");
    $stmt->execute([$secondary]);
    
    $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'accent_color'");
    $stmt->execute([$accent]);
    
    $success = "Theme settings saved successfully!";
    
    // Refresh settings
    $settings['template_theme'] = $theme;
    $current_theme = $theme;
}
?>

<?php include '../../includes/header.php'; ?>

<div class="admin-page">
    <div class="admin-page-header">
        <h1>Template Settings</h1>
    </div>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="settings-grid">
        <!-- Theme Selection -->
        <div class="settings-card">
            <h2>Theme Selection</h2>
            <p>Choose a pre-designed theme for your store</p>
            
            <form method="POST" class="theme-form">
                <div class="theme-options">
                    <label class="theme-option <?php echo $current_theme == 'light' ? 'selected' : ''; ?>">
                        <input type="radio" name="theme" value="light" <?php echo $current_theme == 'light' ? 'checked' : ''; ?>>
                        <div class="theme-preview theme-light-preview">
                            <div class="preview-header"></div>
                            <div class="preview-content"></div>
                            <div class="preview-footer"></div>
                        </div>
                        <span>Light Theme</span>
                    </label>
                    
                    <label class="theme-option <?php echo $current_theme == 'dark' ? 'selected' : ''; ?>">
                        <input type="radio" name="theme" value="dark" <?php echo $current_theme == 'dark' ? 'checked' : ''; ?>>
                        <div class="theme-preview theme-dark-preview">
                            <div class="preview-header"></div>
                            <div class="preview-content"></div>
                            <div class="preview-footer"></div>
                        </div>
                        <span>Dark Theme</span>
                    </label>
                    
                    <label class="theme-option <?php echo $current_theme == 'autumn' ? 'selected' : ''; ?>">
                        <input type="radio" name="theme" value="autumn" <?php echo $current_theme == 'autumn' ? 'checked' : ''; ?>>
                        <div class="theme-preview theme-autumn-preview">
                            <div class="preview-header"></div>
                            <div class="preview-content"></div>
                            <div class="preview-footer"></div>
                        </div>
                        <span>Autumn Theme</span>
                    </label>
                </div>
                
                <hr>
                
                <h3>Custom Colors</h3>
                <div class="color-options">
                    <div class="color-field">
                        <label>Primary Color</label>
                        <input type="color" name="primary_color" value="<?php echo $primary_color; ?>">
                        <span class="color-value"><?php echo $primary_color; ?></span>
                    </div>
                    <div class="color-field">
                        <label>Secondary Color</label>
                        <input type="color" name="secondary_color" value="<?php echo $secondary_color; ?>">
                        <span class="color-value"><?php echo $secondary_color; ?></span>
                    </div>
                    <div class="color-field">
                        <label>Accent Color</label>
                        <input type="color" name="accent_color" value="<?php echo $accent_color; ?>">
                        <span class="color-value"><?php echo $accent_color; ?></span>
                    </div>
                </div>
                
                <button type="submit" class="btn-save">Save Settings</button>
            </form>
        </div>
        
        <!-- Live Preview -->
        <div class="settings-card">
            <h2>Live Preview</h2>
            <p>See how your store will look</p>
            
            <div class="live-preview" id="livePreview">
                <div class="preview-nav">
                    <div class="preview-logo">SoleMate</div>
                    <div class="preview-links">
                        <span>Home</span>
                        <span>Shop</span>
                        <span>About</span>
                    </div>
                </div>
                <div class="preview-hero">
                    <h3>Premium Shoes</h3>
                    <p>Find your perfect fit</p>
                </div>
                <div class="preview-products">
                    <div class="preview-product"></div>
                    <div class="preview-product"></div>
                    <div class="preview-product"></div>
                </div>
                <div class="preview-footer">
                    <span>&copy; 2026 SoleMate</span>
                </div>
            </div>
            
            <div class="preview-note">
                <i class="fas fa-info-circle"></i> Colors will update when you save changes
            </div>
        </div>
    </div>
</div>

<style>
.admin-page { padding: 20px; background: #f1f5f9; min-height: 100vh; }
.admin-page-header h1 { font-size: 28px; color: #1e293b; margin-bottom: 25px; }
.alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
.alert-success { background: #d1fae5; color: #059669; }
.settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
.settings-card { background: white; border-radius: 16px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
.settings-card h2 { font-size: 20px; margin-bottom: 10px; }
.settings-card p { color: #64748b; margin-bottom: 20px; }
.theme-options { display: flex; gap: 20px; margin-bottom: 25px; flex-wrap: wrap; }
.theme-option { cursor: pointer; text-align: center; }
.theme-option input { display: none; }
.theme-preview { width: 120px; height: 90px; border-radius: 12px; overflow: hidden; margin-bottom: 8px; border: 3px solid transparent; transition: all 0.3s; }
.theme-option.selected .theme-preview { border-color: #3b82f6; }
.theme-light-preview { background: #ffffff; }
.theme-light-preview .preview-header { background: #1e293b; height: 20px; }
.theme-light-preview .preview-content { background: #f8fafc; height: 40px; margin: 5px; }
.theme-light-preview .preview-footer { background: #f1f5f9; height: 15px; }
.theme-dark-preview { background: #0f172a; }
.theme-dark-preview .preview-header { background: #1e293b; height: 20px; }
.theme-dark-preview .preview-content { background: #1e293b; height: 40px; margin: 5px; }
.theme-dark-preview .preview-footer { background: #0f172a; height: 15px; }
.theme-autumn-preview { background: #fffbeb; }
.theme-autumn-preview .preview-header { background: #78350f; height: 20px; }
.theme-autumn-preview .preview-content { background: #fef3c7; height: 40px; margin: 5px; }
.theme-autumn-preview .preview-footer { background: #451a03; height: 15px; }
.color-options { display: flex; gap: 20px; margin: 20px 0; flex-wrap: wrap; }
.color-field { display: flex; align-items: center; gap: 10px; }
.color-field label { font-size: 14px; }
.color-field input { width: 50px; height: 40px; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer; }
.color-value { font-family: monospace; font-size: 12px; color: #64748b; }
.btn-save { padding: 12px 30px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer; margin-top: 20px; }
.live-preview { background: var(--preview-bg, white); border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; }
.preview-nav { display: flex; justify-content: space-between; padding: 12px 20px; background: var(--preview-secondary, #1e293b); color: white; }
.preview-logo { font-weight: bold; }
.preview-links { display: flex; gap: 15px; }
.preview-hero { padding: 30px; text-align: center; background: var(--preview-primary, #3b82f6); color: white; }
.preview-products { display: flex; gap: 15px; padding: 20px; background: var(--preview-bg-light, #f8fafc); }
.preview-product { flex: 1; height: 60px; background: #e2e8f0; border-radius: 8px; }
.preview-footer { padding: 15px; text-align: center; background: var(--preview-secondary, #1e293b); color: #94a3b8; font-size: 12px; }
.preview-note { margin-top: 15px; font-size: 13px; color: #64748b; text-align: center; }
hr { margin: 20px 0; border-color: #e2e8f0; }
@media (max-width: 1024px) {
    .settings-grid { grid-template-columns: 1fr; }
}
</style>

<script>
// Update live preview colors
document.querySelectorAll('input[name="primary_color"], input[name="secondary_color"], input[name="accent_color"]').forEach(input => {
    input.addEventListener('input', updatePreviewColors);
});

function updatePreviewColors() {
    const primary = document.querySelector('input[name="primary_color"]').value;
    const secondary = document.querySelector('input[name="secondary_color"]').value;
    const preview = document.getElementById('livePreview');
    
    preview.style.setProperty('--preview-primary', primary);
    preview.style.setProperty('--preview-secondary', secondary);
    
    // Update preview elements
    const hero = preview.querySelector('.preview-hero');
    if (hero) hero.style.backgroundColor = primary;
    
    const nav = preview.querySelector('.preview-nav');
    if (nav) nav.style.backgroundColor = secondary;
    
    const footer = preview.querySelector('.preview-footer');
    if (footer) footer.style.backgroundColor = secondary;
}

// Theme preview selection
document.querySelectorAll('.theme-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.theme-option').forEach(opt => opt.classList.remove('selected'));
        this.classList.add('selected');
        this.querySelector('input').checked = true;
    });
});
</script>

<?php include '../../includes/footer.php'; ?>