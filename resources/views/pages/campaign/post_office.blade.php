

<div class="form-group formBox">
    <label class=" col-form-label" for="campaign_postcode"> Police Station </label>
    <div class="formInput campaign_postcode_div">
    <!--<select name="campaign_postcode[]" id="campaign_postcode"  class="form-control" multiple>


                        <?php /*
                            if(count($items)>0){
                            foreach ($items as $item) { */?>
            <option value="<?php /*echo $item->postCode; */?>"><?php /*echo ucfirst($item->postOffice).'('.$item->postCode.')'; */?></option>
                        <?php /*}
                            } */?>

            </select>-->
        <select name="campaign_postcode[]" class="form-control " id="campaign_postcode" multiple multiselect-search='true' multiselect-select-all='true' multiselect-max-items='1'>
            <?php
            if(count($items)>0){
            foreach ($items as $item) { ?>
            <option value="<?php echo $item->postCode; ?>"><?php echo ucfirst($item->postOffice).'('.$item->postCode.')'; ?></option>
            <?php }
            } ?>
        </select>
    </div>
</div>

<script>
    MultiselectDropdown(window.MultiselectDropdownOptions);
</script>

