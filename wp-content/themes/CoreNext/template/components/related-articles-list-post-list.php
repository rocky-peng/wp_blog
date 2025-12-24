<div class="post-item">
    <div class="post-left">
        <a href="{url}" class="a-thumbnail" target="{target}">
            <img data-src="{thumbnail}" src="{loading_img}" class="lazy" width="480" height="300" alt="thumbnail">
        </a>
    </div>
    <div class="post-right">
        <h2 class="post-title" v-pre>
            <a href="{url}" target="{target}">{title}</a>
        </h2>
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