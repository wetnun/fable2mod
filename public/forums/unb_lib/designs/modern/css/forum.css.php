
/* -------------------- forums container -------------------- */

.all_forums_section
{
	margin-top: 12px;
}
.all_forums_container
{
	clear: both;
	width: 100%;
	overflow: hidden;
}

.forums_sublevel
{
	border-left: solid 1px #E8E8E8;
	padding-left: 20px;
}

.forum_container
{
	clear: both;
	border: solid 1px #A5BFF1;
	margin: 12px auto 1px;
	padding: 1px;
}
.forum_container.first
{
	margin-top: 1px;
}
.forum_container.forum_category
{
	border: none;
	padding: 0px;
}

.forum_content
{
	padding: 5px 5px 5px 5px;
}
.forum_content.forum_forum
{
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bl13.png);
	min-height: 30px;
}
.forum_content.forum_weblink
{
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bl13.png);
	min-height: 30px;
}
.forum_content.forum_category
{
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bk13.png);
	padding-right: 7px;
}
.forum_content.forum_category.inner
{
	/*margin-top: 12px;*/
}
.forum_content.forum_message
{
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bl17.png);
}
.forum_content.forum_edit
{
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bl13.png);
	padding-left: 55px;
}
.forum_container.forum_category .forum_content.forum_edit
{
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bk13.png);
	padding-left: 25px;
}
.forum_content.forum_separator
{
	padding-top: 0;
	background: url(https://pub-55b43e9b8d624769bc634e7f87252764.r2.dev/fable2mod.com/forums/unb_lib/designs/modern/img/shade_bl13.png);
	padding-bottom: 0;
}
.forum_content.forum_separator div
{
	border-top: solid 1px #A5BFF1;
}

.forum_content.forum_forum .forum_icon,
.forum_content.forum_weblink .forum_icon,
.forum_content.forum_category .forum_icon
{
	height: 50px;
	margin-bottom: -50px;
}
.forum_content.forum_forum .forum_data,
.forum_content.forum_weblink .forum_data,
.forum_content.forum_category .forum_data
{
	margin-left: 50px;
	margin-top: 2px;
}
/*.forum_content.forum_forum .forum_counter,*/
.forum_content.forum_weblink .forum_counter,
.forum_content.forum_category .forum_counter
{
	margin-left: 50px;
	text-align: right;
	padding-top: 3px;
	color: #707070;
	font-size: 11px;
}
.forum_content.forum_category .forum_icon
{
	height: 15px;
	margin-bottom: -20px;
	padding-top: 5px;
	line-height: 1px;   /* icons are displayed too deep in firefox otherwise */
}
.forum_content.forum_category .forum_data
{
	margin-left: 20px;
}
.forum_content.forum_category .forum_counter
{
	margin-left: 20px;
}

.forum_content.forum_forum .forum_data .name,
.forum_content.forum_weblink .forum_data .name,
.forum_content.forum_category .forum_data .name
{
	font-weight: bold;
	font-size: 1.1em;
}
.forum_content.forum_forum .forum_data .info,
.forum_content.forum_weblink .forum_data .info,
.forum_content.forum_category .forum_data .info
{
	float: right;
}
.forum_content.forum_forum .forum_data .new,
.forum_content.forum_category .forum_data .new
{
	font-weight: bold;
	font-size: 11px;
	color: #FF8000;
}
/*.forum_content.forum_forum .forum_data .desc,*/
.forum_content.forum_weblink .forum_data .desc,
.forum_content.forum_category .forum_data .desc
{
	color: #404040;
	width: 75%;
}

.forum_edit table td.leftcol
{
	width: 100px;
	padding-right: 10px;
	white-space: nowrap;
}

.all_forum_actions_top
{
	color: #404040;
	text-align: right;
}
.all_forum_actions_bottom
{
	margin-top: 3px;
	color: #404040;
	text-align: right;
}

/* forum counter data table */
.forum_content.forum_forum .forum_counter
{
	margin-left: 50px;
}
.forum_content.forum_forum .forum_counter table
{
	width: 100%;
}
.forum_content.forum_forum .forum_counter table td
{
	padding-top: 3px;
	color: #707070;
	vertical-align: bottom;
}
.forum_content.forum_forum .forum_counter table td.desc
{
	color: #404040;
	width: 49%;
	padding-right: 10px;
	vertical-align: top;
}
.forum_content.forum_forum .forum_counter table td.threadcount
{
	width: 11%;
	text-align: center;
	font-size: 11px;
}
.forum_content.forum_forum .forum_counter table td.postcount
{
	width: 12%;
	text-align: center;
	font-size: 11px;
}
.forum_content.forum_forum .forum_counter table td.lastpost
{
	width: 28%;
	text-align: right;
	font-size: 11px;
}

