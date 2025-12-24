<div class="post-item">
    <div class="post-left" hide="{hide_thumbnail}">
        <a href="{url}" class="a-thumbnail" target="{target}">
            <img data-src="{thumbnail}" src="{loading_img}" class="lazy" width="480" height="300" alt="thumbnail" hide="{hide_loading_img}">
            <img src="{thumbnail}" class="lazy" width="480" height="300" alt="thumbnail" hide="{hide_note_loading_img}" loading="lazy">
        </a>
        <div class="cat-float">
            <a href="{cat_url}" target="{target}">{cat_name}</a>
        </div>
    </div>
    <div class="post-right">
        <div class="post-new" hide="{hide_new}">new</div>
        <div>
            <h2 class="post-title" v-pre>
                <span class="item-sticky" hide="{hide_sticky}">置顶</span><a href="{url}" target="{target}">{title}
                    <span hide="{hide_sub_title}" class="item-sub-title">
                        <span hide="{hide_title_default}">[{sub_title}]</span>
                        <span hide="{hide_title_color}" style="color:{sub_title_color}">[{sub_title}]</span>
                    </span>
                </a>
            </h2>

            <div class="post-excerpt" v-pre>
                {post_excerpt}
            </div>
        </div>
        <div class="post-meta">
            <div>{date} {author_name}</div>
            <div>
                <span v-if="'{views}'!=''"><i class="el-icon-view"></i> {views}</span>
                <span><i class="el-icon-chat-square"></i> {comment_number}</span>
                <span><i class="czs-heart-l"></i> {post_like}</span>
            </div>
        </div>

    </div>
</div>