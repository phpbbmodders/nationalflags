/**
 *
 * National Flags extension for the phpBB Forum Software package
 *
 * @copyright (c) 2020 RMcGirr83
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Shows the chosen flag next to the flag selector in the UCP, registration and ACP.
 *
 */

(function($) { // Avoid conflicts with other libraries
	'use strict';

	$("#user_flag").change(function () {
		var flag_id = $(this).val();
		$.ajax({
			url: AJAX_FLAG_INFO.replace(/[^\/]+$/, flag_id),
			dataType: 'text',
			success: function(data){
				var json = $.parseJSON(data);
				if (json.error)
				{
					$('#flag_image').addClass('error').text(json.error).show();
				}
				else if (!json.flag_image)
				{
					// No flag chosen
					$('#flag_image').removeClass('error').empty().hide();
				}
				else
				{
					// Set the values as attributes, not HTML, so a flag name can never become markup
					$('#flag_image').removeClass('error').empty().append($('<img>', {
						'class': 'flag_image',
						src: json.flag_image,
						alt: json.flag_name,
						title: json.flag_name
					})).show();
				}
			}
		});
	});
})(jQuery); // Avoid conflicts with other libraries
