<?php
/** All SQL that touches `posts` and `liked`. */
final class PostRepository
{
    /** Columns shared by every post query. liked_by_me is 1/0 for the given viewer. */
    private static function baseSelect()
    {
        return 'SELECT p.Post_ID, p.user_id, p.Description, p.image, p.likes, p.`Date`,
                       u.username, u.user_avatar,
                       EXISTS(SELECT 1 FROM liked l WHERE l.post_id = p.Post_ID AND l.user_id = ?) AS liked_by_me
                FROM posts p
                INNER JOIN users u ON u.ID = p.user_id';
    }

    /** Newest first. $viewerId = logged-in user (to mark liked posts). */
    public static function feed($viewerId)
    {
        return Database::all(self::baseSelect() . ' ORDER BY p.Post_ID DESC', [(int) $viewerId]);
    }

    public static function byUser($userId, $viewerId)
    {
        return Database::all(
            self::baseSelect() . ' WHERE p.user_id = ? ORDER BY p.Post_ID DESC',
            [(int) $viewerId, (int) $userId]
        );
    }

    public static function find($postId, $viewerId)
    {
        return Database::one(
            self::baseSelect() . ' WHERE p.Post_ID = ?',
            [(int) $viewerId, (int) $postId]
        );
    }

    /** @return int new post id */
    public static function create($userId, $description, $imageFile)
    {
        return Database::insert(
            'INSERT INTO posts (user_id, Description, image, likes) VALUES (?, ?, ?, 0)',
            [(int) $userId, $description, $imageFile]
        );
    }

    /**
     * Like or unlike (toggle) and refresh the cached counter.
     *
     * @return array|null ['liked' => bool, 'likes' => int], or null if the post does not exist
     */
    public static function toggleLike($postId, $userId)
    {
        $postId = (int) $postId;
        $userId = (int) $userId;

        return Database::transaction(function () use ($postId, $userId) {
            // lock the post row so two quick clicks cannot corrupt the counter
            if (Database::value('SELECT Post_ID FROM posts WHERE Post_ID = ? FOR UPDATE', [$postId]) === null) {
                return null;
            }

            $already = Database::value(
                'SELECT 1 FROM liked WHERE post_id = ? AND user_id = ?',
                [$postId, $userId]
            ) !== null;

            if ($already) {
                Database::execute('DELETE FROM liked WHERE post_id = ? AND user_id = ?', [$postId, $userId]);
            } else {
                Database::execute('INSERT INTO liked (post_id, user_id) VALUES (?, ?)', [$postId, $userId]);
            }

            Database::execute(
                'UPDATE posts SET likes = (SELECT COUNT(*) FROM liked WHERE post_id = ?) WHERE Post_ID = ?',
                [$postId, $postId]
            );

            return [
                'liked' => !$already,
                'likes' => (int) Database::value('SELECT likes FROM posts WHERE Post_ID = ?', [$postId]),
            ];
        });
    }
}
