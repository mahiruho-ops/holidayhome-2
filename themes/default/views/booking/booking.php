<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-search"></i>Search Hotel</h2>
    </div>
    <div class="box-content">
        <?php
            $this->load->view($this->theme . 'search');
        ?>
        
    </div>
</div>
<?php
    if(isset($hotels))
    {
    ?>
        <div class="box">
            <div class="box-header">
                <h2 class="blue"><i class="fa-fw fa fa-search"></i>Search Result</h2>
            </div>
            <div class="box-content">
            <?php
                if(isset($hotels) && count($hotels) > 0)
                {
                    foreach($hotels as $hotel)
                    {
                        echo "<pre>";
                        print_r($hotel);
                    }
                }
                else{
                ?>
                    <p>No hotels found. Try another location.</p>
                <?php
                }
            ?>    
            </div>
        </div>
    <?php
    }
?>

