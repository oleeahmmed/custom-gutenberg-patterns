<?php
// custom-gutenberg-patterns/patterns/about-us.php
register_block_pattern(
    'cgp/about-us-section', // প্যাটার্ন স্ল্যাগ
    array(
        'title'       => __( 'আমাদের সম্পর্কে সেকশন', 'custom-gutenberg-patterns' ), // প্যাটার্নের শিরোনাম
        'description' => __( 'একটি সাধারণ "আমাদের সম্পর্কে" সেকশন, শিরোনাম এবং প্যারাগ্রাফ সহ।', 'custom-gutenberg-patterns' ), // প্যাটার্নের বর্ণনা
        'categories'  => array( 'cgp-patterns' ), // কাস্টম ক্যাটাগরি
        'content'     => '<!-- wp:group {"align":"full","className":"py-16 px-4 bg-gray-100 text-center"} -->
                          <div class="wp-block-group alignfull py-16 px-4 bg-gray-100 text-center">
                              <!-- wp:heading {"level":2,"className":"text-4xl font-bold mb-4 text-gray-800"} -->
                              <h2 class="text-4xl font-bold mb-4 text-gray-800">আমাদের গল্প</h2>
                              <!-- /wp:heading -->
                              <!-- wp:paragraph {"className":"text-lg text-gray-600 max-w-3xl mx-auto"} -->
                              <p class="text-lg text-gray-600 max-w-3xl mx-auto">আমরা একটি নিবেদিত দল যারা আপনার প্রয়োজন মেটাতে উচ্চ-মানের সমাধান প্রদানে বিশ্বাসী। আমাদের লক্ষ্য হল উদ্ভাবন এবং শ্রেষ্ঠত্বের মাধ্যমে আপনার ব্যবসাকে এগিয়ে নিয়ে যাওয়া।</p>
                              <!-- /wp:paragraph -->
                          </div>
                          <!-- /wp:group -->',
    )
);