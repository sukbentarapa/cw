<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function get_bootstrap_pagination_config($base_url, $total_rows, $per_page, $uri_segment = 4)
{
	return [
		'base_url' => $base_url,
		'total_rows' => $total_rows,
		'per_page' => $per_page,
		'uri_segment' => $uri_segment,
		'use_page_numbers' => FALSE,
		'full_tag_open' => '<div class="pagination"><ul>',
		'full_tag_close' => '</ul></div>',
		'num_tag_open' => '<li>',
		'num_tag_close' => '</li>',
		'cur_tag_open' => '<li class="active"><span>',
		'cur_tag_close' => '</span></li>',
		'prev_tag_open' => '<li>',
		'prev_tag_close' => '</li>',
		'next_tag_open' => '<li>',
		'next_tag_close' => '</li>',
		'first_tag_open' => '<li>',
		'first_tag_close' => '</li>',
		'last_tag_open' => '<li>',
		'last_tag_close' => '</li>',
	];
}
