<?php

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;

function BulkCouponGenerator_config() {
    return [
        'name' => 'Bulk Coupon Generator',
        'description' => 'Create multiple promo codes at once.',
        'version' => '1.0',
        'author' => 'YourName',
        'fields' => []
    ];
}

function BulkCouponGenerator_output($vars) {
    $products = Capsule::table('tblproducts')->get();
    $html = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $prefix = $_POST['prefix'];
        $discountType = $_POST['type'];
        $discountValue = $_POST['value'];
        $numCoupons = (int)$_POST['number'];
        $uses = (int)$_POST['uses'];
        $productIds = isset($_POST['products']) ? implode(',', $_POST['products']) : '';
        $expiration = $_POST['expiration'] ?? '';
        $recurring = isset($_POST['recurring']) ? '1' : '0';
        $lifetime = isset($_POST['lifetime']) ? '1' : '0';
        $applyOnce = isset($_POST['applyonce']) ? '1' : '0';
        $newSignups = isset($_POST['newsignups']) ? '1' : '0';
        $existingClient = isset($_POST['existingclient']) ? '1' : '0';
        $oncePerClient = isset($_POST['onceperclient']) ? '1' : '0';

        $promoData = [];
        $generatedCodes = [];

        for ($i = 0; $i < $numCoupons; $i++) {
            $code = strtoupper($prefix . bin2hex(random_bytes(4)));
            $generatedCodes[] = $code;

            $promoData[] = [
                'code' => $code,
                'type' => $discountType,
                'recurring' => $recurring,
                'value' => $discountValue,
                'appliesto' => $productIds,
                'expirationdate' => $expiration ?: null,
                'maxuses' => $uses,
                'lifetimepromo' => $lifetime,
                'applyonce' => $applyOnce,
                'newsignups' => $newSignups,
                'existingclient' => $existingClient,
                'onceperclient' => $oncePerClient,
            ];
        }

        foreach ($promoData as $data) {
            Capsule::table('tblpromotions')->insert($data);
        }

        $html .= "<div class='alert alert-success'>Successfully created {$numCoupons} promo codes.</div>";
        $html .= "<textarea readonly rows='10' style='width: 100%;'>" . implode("\n", $generatedCodes) . "</textarea><br><br>";
        $html .= "<a href='data:text/plain;charset=utf-8," . urlencode(implode("\n", $generatedCodes)) . "' download='coupons.txt' class='btn btn-success'>Download Codes</a><br><br>";
    }

    $html .= '<form method="post">
        <label>Prefix:</label><br>
        <input type="text" name="prefix" required><br><br>

        <label>Discount Type:</label><br>
        <select name="type">
            <option value="Percentage">Percentage</option>
            <option value="Fixed Amount">Fixed Amount</option>
        </select><br><br>

        <label>Discount Value:</label><br>
        <input type="number" name="value" step="0.01" required><br><br>

        <label>Number of Coupons:</label><br>
        <input type="number" name="number" min="1" max="1000" required><br><br>

        <label>Max Uses per Coupon:</label><br>
        <input type="number" name="uses" min="1" required><br><br>

        <label>Expiration Date (YYYY-MM-DD):</label><br>
        <input type="date" name="expiration"><br><br>

        <label><input type="checkbox" name="recurring"> Recurring</label><br>
        <label><input type="checkbox" name="lifetime"> Lifetime Promo</label><br>
        <label><input type="checkbox" name="applyonce" checked> Apply Once</label><br>
        <label><input type="checkbox" name="newsignups"> New Signups Only</label><br>
        <label><input type="checkbox" name="existingclient" checked> Existing Clients</label><br>
        <label><input type="checkbox" name="onceperclient"> Once Per Client</label><br><br>

        <label for="products">Select Products (Ctrl+Click to select multiple):</label><br>
        <select name="products[]" multiple size="5" style="width: 100%; margin-bottom: 15px;">';

    foreach ($products as $product) {
        $html .= '<option value="' . $product->id . '">' . $product->name . '</option>';
    }

    $html .= '</select><br><br>
        <input type="submit" value="Generate Coupons" class="btn btn-primary">
    </form>';

    echo $html;
}