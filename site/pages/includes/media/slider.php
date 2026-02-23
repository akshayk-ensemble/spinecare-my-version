<?php
$priorityItm = $db->get('[pages=p]', array('#join'=>'join media as m on m.pageid=p.id', 'p.type'=>'media', 'm.priority'=>1, '#all'=>1), 'p.slug, p.heading, m.image');
if(!empty($priorityItm->data)){
    ?>
    <div class="slide-top">
        <div class="owl-slider">
            <div id="carousel-2" class="owl-carousel">
                <?php
                foreach($priorityItm->data as $pritm){
                    ?>
                    <div class="item">
                      <a href="<?php echo $pritm->slug?>/">   
                        <div class="bg" style="background-image: url(uploads/media/<?php echo $site->get_file_variation($pritm->image, '400x267')?>); background-size:contain;">
                            <h4><?php echo $site->more($pritm->heading, 40)?></h4>
                        </div>
                      </a>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>
    <?php
}
?>