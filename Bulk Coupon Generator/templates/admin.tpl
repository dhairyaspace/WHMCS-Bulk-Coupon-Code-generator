<h2>Bulk Coupon Generator</h2>

<form method="post">
    <input type="hidden" name="action" value="generate">

    <div class="form-group">
        <label>Prefix (optional):</label>
        <input type="text" name="prefix" class="form-control">
    </div>

    <div class="form-group">
        <label>Discount Type:</label>
        <select name="discount_type" class="form-control">
            <option value="Percentage">Percentage</option>
            <option value="Fixed Amount">Fixed Amount</option>
        </select>
    </div>

    <div class="form-group">
        <label>Discount Value:</label>
        <input type="number" step="0.01" name="discount_value" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Applies to Products:</label>
        <select name="product_ids[]" class="form-control" multiple>
            {foreach from=$products item=product}
                <option value="{$product.id}">{$product.name}</option>
            {/foreach}
        </select>
    </div>

    <div class="form-group">
        <label><input type="checkbox" name="requires_product"> Requires Product to Use</label>
    </div>

    <div class="form-group">
        <label>Max Uses (Global):</label>
        <input type="number" name="max_uses" class="form-control" value="0">
    </div>

    <div class="form-group">
        <label>Max Uses per Client:</label>
        <input type="number" name="max_uses_per_client" class="form-control" value="1">
    </div>

    <div class="form-group">
        <label>Expiry Date (YYYY-MM-DD):</label>
        <input type="date" name="expiry_date" class="form-control">
    </div>

    <div class="form-group">
        <label>Number of Promo Codes to Generate:</label>
        <input type="number" name="code_count" class="form-control" value="10">
    </div>

    <button class="btn btn-primary">Generate Codes</button>
</form>

<br><br>
{$resultHtml}
