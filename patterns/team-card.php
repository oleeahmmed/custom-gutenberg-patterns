<?php
// custom-gutenberg-patterns/patterns/team-card.php
register_block_pattern(
    'cgp/team-card', // প্যাটার্ন স্ল্যাগ
    array(
        'title'       => __( 'টিম মেম্বার কার্ড', 'custom-gutenberg-patterns' ), // প্যাটার্নের শিরোনাম
        'description' => __( 'একটি একক টিম মেম্বার কার্ড, ছবি, নাম এবং পদবি সহ।', 'custom-gutenberg-patterns' ), // প্যাটার্নের বর্ণনা
        'categories'  => array( 'cgp-patterns' ), // কাস্টম ক্যাটাগরি
        'content'     => '<!-- wp:group {"className":"p-6 bg-white rounded-lg shadow-md text-center max-w-xs mx-auto"} -->
                          <div class="wp-block-group p-6 bg-white rounded-lg shadow-md text-center max-w-xs mx-auto">
                              <!-- wp:image {"id":123,"sizeSlug":"large","linkDestination":"none","className":"w-32 h-32 rounded-full mx-auto mb-4 object-cover"} -->
                              <figure class="wp-block-image size-large w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                                  <img src="/placeholder.svg?height=128&width=128" alt="টিম মেম্বার ছবি" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover"/>
                              </figure>
                              <!-- /wp:image -->
                              <!-- wp:heading {"level":3,"className":"text-xl font-semibold text-gray-900 mb-1"} -->
                              <h3 class="text-xl font-semibold text-gray-900 mb-1">সাদিয়া রহমান</h3>
                              <!-- /wp:heading -->
                              <!-- wp:paragraph {"className":"text-gray-500"} -->
                              <p class="text-gray-500">প্রজেক্ট ম্যানেজার</p>
                              <!-- /wp:paragraph -->
                          </div>
                          <!-- /wp:group -->',
    )
);