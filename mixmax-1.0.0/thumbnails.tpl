<!-- $Id: thumbnails.tpl 1900 2007-03-12 22:33:53Z rub $ -->
<!-- BEGIN thumbnails -->
<div class="thumbnails">

  <!-- BEGIN line -->
  <!-- BEGIN thumbnail -->
  <div class="thumb">
        <a href="{thumbnails.line.thumbnail.U_IMG_LINK}">
            <img class="thumbnail" src="{thumbnails.line.thumbnail.IMAGE}"
	    alt="{thumbnails.line.thumbnail.IMAGE_ALT}"
	    title="{thumbnails.line.thumbnail.IMAGE_TITLE}">
        </a>
      <p>
      <!-- BEGIN element_name -->
      {thumbnails.line.thumbnail.element_name.NAME}
      <!-- END element_name -->
      <!-- BEGIN category_name -->
      [{thumbnails.line.thumbnail.category_name.NAME}]
      <!-- END category_name -->
      {thumbnails.line.thumbnail.IMAGE_TS}

	      <span class="techinfo">
	      <!-- BEGIN nb_hits -->
	       [{thumbnails.line.thumbnail.nb_hits.HITS}]
	      <!-- END nb_hits -->
	      <!-- BEGIN nb_comments -->
	        &ndash; {thumbnails.line.thumbnail.nb_comments.NB_COMMENTS}
	      <!-- END nb_comments -->
	      </span>
      </p>
  </div>
  <!-- END thumbnail -->
  <!-- END line -->
	<hr class="separation"">
<!-- END thumbnails --> 
