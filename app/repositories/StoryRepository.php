<?php
/** All SQL that touches `stories`. */
final class StoryRepository
{
    /** Grouped by author (the story viewer groups stories of one user together). */
    public static function all()
    {
        return Database::all(
            'SELECT s.Story_ID, s.user_id, s.`text`, s.image, u.username, u.user_avatar
             FROM stories s
             INNER JOIN users u ON u.ID = s.user_id
             ORDER BY s.user_id DESC, s.Story_ID ASC'
        );
    }

    /** @return int new story id */
    public static function create($userId, $text, $imageFile)
    {
        return Database::insert(
            'INSERT INTO stories (user_id, `text`, image) VALUES (?, ?, ?)',
            [(int) $userId, $text, $imageFile]
        );
    }
}
