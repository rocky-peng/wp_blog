<div class="post-item">
    <div class="post-left">
        <a href="{url}" class="a-thumbnail" target="{target}">
            <img data-src="{thumbnail}" src="{loading_img}" class="lazy" width="480" height="300" alt="thumbnail">
        </a>
        <div class="cat-float">
            <a href="{cat_url}" target="{target}">{cat_name}</a>
        </div>
    </div>
    <div class="post-right">
        <div class="post-new" hide="{hide_new}">new</div>
        <h2 class="post-title" v-pre>
            <span class="item-sticky" hide="{hide_sticky}">置顶</span><a href="{url}" target="{target}">{title}</a>
        </h2>
        <div class="tag-warp">
            <div class="cat-warp" v-pre>
                <a href="{cat_url}" target="{target}">{cat_name}</a>
            </div>
        </div>

        <div class="post-info">
            <div class="post-excerpt" v-pre>
                {post_excerpt}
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
</div>