# Date Range Implementation - Testing Guide

## Quick Test Workflow

### Step 1: Access the Application
1. Open browser to: `http://127.0.0.1:8000`
2. Login with test user:
   - Email: `admin@localhost`
   - Password: `admin123`

### Step 2: Create New Activity with Date Range
1. Click **📝 Buat Rencana Kegiatan** in sidebar or homepage
2. Fill the form:
   - **Tema**: Select any option (e.g., Pemberdayaan)
   - **Bidang**: Enter a field (e.g., Ekonomi)
   - **📅 Tanggal Mulai**: Select a start date (e.g., 2026-03-01)
   - **📅 Tanggal Selesai**: Select an end date (e.g., 2026-03-05)
   - **Nama Kegiatan**: Enter activity name (e.g., Workshop Kewirausahaan)
   - **Pelaksana**: Enter person in charge (e.g., Ahmad Habibullah)
   - **Peserta**: Enter number (e.g., 50)
   - **Anggaran**: Enter budget in Rp (e.g., 5000000)
   - **Rencana Kegiatan**: Optional - enter what you plan to do
   - **Keterangan**: Optional - add notes

3. Click **✓ Simpan & Lanjut ke Realisasi**

### Step 3: Verify Date Range in Realisasi Phase
Expected behavior:
- ✅ Form should accept the date range without errors
- ✅ Redirected to Realisasi page
- ✅ Kegiatan appears in the list with badge: "🚀 Sedang Direalisasi"
- ✅ Date display shows: "01 Mar - 05 Mar 2026" format

### Step 4: Test Realisasi Phase
1. See kegiatan with date range displayed
2. Click **✓ Terealizasi** button
   - Expected: Badge changes to "✓ Terealizasi"
   - Expected: Photo upload section appears
3. Optionally upload photos (jpg/png files)

### Step 5: Transfer to Laporan
1. Click **📊 Lihat di Laporan** button
2. Expected: Activity appears in Laporan page
3. Expected: Date range displayed as "01/03/2026 - 05/03/2026" in list

### Step 6: Test Date Validation
Create another activity and test:
1. **Invalid**: Try Tanggal Selesai BEFORE Tanggal Mulai
   - Expected: Error message "Tanggal selesai harus sama atau sesudah tanggal mulai"
2. **Valid**: Selesai = Mulai (same day)
   - Expected: Should be accepted

### Step 7: Test Edit Functionality
1. Go to Rencana page (before terealisasi)
2. Look for edit button (may need to add to interface)
3. Expected: Can edit kegiatan that's not yet marked terealizasi
4. Change Tanggal Mulai or Tanggal Selesai
5. Expected: Changes save successfully

### Step 8: Test Bulan Grouping
1. Create activities for different months:
   - Activity 1: Tanggal Mulai: 2026-02-15
   - Activity 2: Tanggal Mulai: 2026-03-20
   - Activity 3: Tanggal Mulai: 2026-04-10
2. Go to Laporan page and filter by different months
3. Expected: Activities group correctly by Tanggal Mulai month

## Validation Test Cases

### Test Case 1: Date Range Validation
```
Tanggal Mulai:   2026-03-01
Tanggal Selesai: 2026-02-28
Expected: ❌ ERROR - Selesai harus >= Mulai
```

### Test Case 2: Same Day Activity
```
Tanggal Mulai:   2026-03-05
Tanggal Selesai: 2026-03-05
Expected: ✅ ALLOWED - Duration: 1 hari
```

### Test Case 3: Multi-week Activity
```
Tanggal Mulai:   2026-03-01
Tanggal Selesai: 2026-03-21
Expected: ✅ ALLOWED - Duration: 21 hari
```

### Test Case 4: Invalid Dates
```
Tanggal Mulai:   2026-13-01  (invalid month)
Tanggal Selesai: 2026-03-05
Expected: ❌ ERROR - Invalid date format
```

### Test Case 5: Empty Dates
```
Tanggal Mulai:   [empty]
Tanggal Selesai: 2026-03-05
Expected: ❌ ERROR - Field required
```

## UI Display Verification

### Rencana Index View
✅ Should show format: "**dd MMM** - **dd MMM YYYY**"
- Example: "01 Mar - 05 Mar 2026"

### Monitoring Kegiatan View
✅ Info Grid should show:
- **📅 Tanggal**: "01 Mar - 05 Mar 2026"

✅ Rentang Pelaksanaan section (after terealizasi) should show:
- "📅 Rentang Pelaksanaan:"
- "01 Mar 2026 hingga 05 Mar 2026 [5 hari]"

### Laporan Kegiatan View
✅ Desktop table should show:
- "01/03/2026 - 05/03/2026"

✅ Mobile list should show:
- "📅 01/03/2026 - 05/03/2026"

## Database Verification

### Check Migration Status
```bash
php artisan migrate:status
```
Expected: Should show ✓ 2026_02_25_change_tanggal_to_date_range

### View New Columns
```bash
php artisan tinker
>>> $kegiatan = App\Models\Kegiatan::first();
>>> $kegiatan->tanggal_mulai;     // Check start date
>>> $kegiatan->tanggal_selesai;   // Check end date
```

## Troubleshooting

### Issue: "Column not found" error
**Cause**: Migration didn't run
**Solution**: 
```bash
php artisan migrate:fresh --force
php artisan db:seed
```

### Issue: Form shows old tanggal_pelaksanaan field
**Cause**: Browser cache
**Solution**: 
1. Hard refresh (Ctrl+Shift+R on Windows)
2. Clear browser cache for localhost:8000

### Issue: Date range not displaying in views
**Cause**: Blade template not updated
**Solution**: Check files were updated with grep_search

### Issue: Validation fails randomly
**Cause**: Date format mismatch
**Solution**: Check browser date format matches Y-m-d

## Performance Considerations

- Duration calculation uses diffInDays() which is O(1) - minimal performance impact
- Additional columns are nullable for backward compatibility
- No additional queries needed - columns included in existing selects

## Backward Compatibility Notes

1. **Old tanggal_pelaksanaan column remains** - not deleted
2. **Null values handled** - optional() prevents errors if dates are null
3. **Existing data not migrated** - but can be done manually
4. **Old API endpoints still work** - format might show null for dates

## Screenshots Checklist

- [ ] Form with two date inputs side by side
- [ ] Validation error when selesai < mulai
- [ ] Kegiatan list showing date range
- [ ] Monitoring view with date range in info grid
- [ ] Monitoring view with "Rentang Pelaksanaan" section
- [ ] Laporan table with date range column
- [ ] Mobile view with date range display

## Next Steps (Optional Enhancements)

1. **Remove tanggal_pelaksanaan** when no longer needed
   - Create migration to drop column
   - Update error handling for null values

2. **Add date range filter** to laporan
   - Filter activities between specific dates
   - Not just by month

3. **Add duration badges** to activity lists
   - Show "2 days", "1 week", etc.
   - Color-code by duration

4. **Improve calendar view**
   - Show activities on calendar
   - Mark date ranges visually

5. **Add recurring activities**
   - Option to repeat activities
   - Multiple date ranges
