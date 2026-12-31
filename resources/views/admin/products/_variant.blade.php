<div class="variant">
  <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">
  <label>Ukuran<input type="text" name="variants[{{ $i }}][size]" value="{{ $row['size'] ?? '' }}" list="sizes" required></label>
  <label>Nama varian<input type="text" name="variants[{{ $i }}][variant_name]" value="{{ $row['variant_name'] ?? '' }}"></label>
  <label>Warna<input type="text" name="variants[{{ $i }}][color]" value="{{ $row['color'] ?? '' }}"></label>
  <label>SKU<input type="text" name="variants[{{ $i }}][sku]" value="{{ $row['sku'] ?? '' }}" required></label>
  <label>Harga (Rp)<input type="number" name="variants[{{ $i }}][price]" value="{{ $row['price'] ?? '' }}" min="0" step="any" required></label>
  <label>Stok<input type="number" name="variants[{{ $i }}][stock]" value="{{ $row['stock'] ?? 0 }}" min="0" required></label>
  <button class="btn danger remove-variant" type="button">Buang</button>
</div>
