<?php
/** All SQL that touches `comments`. */
final class CommentRepository
{
    /**
     * Comments for many posts in ONE query (instead of one query per post).
     *
     * @param  int[] $postIds
     * @return array post id => list of comment rows (oldest first)
     */
    public static function forPosts(array $postIds)
    {
        $postIds = array_values(array_unique(array_map('intval', $postIds)));
        if (!$postIds) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($postIds), '?'));
        $rows = Database::all(
            "SELECT c.Comment_ID, c.post_nr, c.user_nr, c.comment, c.`Date`, u.username, u.user_avatar
             FROM comments c
             INNER JOIN users u ON u.ID = c.user_nr
             WHERE c.post_nr IN ($placeholders)
             ORDER BY c.Comment_ID ASC",
            $postIds
        );

        $byPost = [];
        foreach ($rows as $row) {
            $byPost[(int) $row['post_nr']][] = $row;
        }
        return $byPost;
    }

    /** @return int new comment id */
    public static function add($postId, $userId, $comment)
    {
        return Database::insert(
            'INSERT INTO comments (user_nr, post_nr, comment) VALUES (?, ?, ?)',
            [(int) $userId, (int) $postId, $comment]
        );
    }
}
