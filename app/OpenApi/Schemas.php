<?php

declare(strict_types=1);

namespace App\OpenApi;

/**
 * @OA\Schema(
 *   schema="Task",
 *   type="object",
 *   @OA\Property(property="id", type="integer"),
 *   @OA\Property(property="title", type="string"),
 *   @OA\Property(property="description", type="string", nullable=true),
 *   @OA\Property(property="status", type="string", enum={"pending","in_progress","done"}),
 *   @OA\Property(property="status_label", type="string"),
 *   @OA\Property(property="priority", type="string", enum={"low","medium","high"}),
 *   @OA\Property(property="priority_label", type="string"),
 *   @OA\Property(property="due_date", type="string", format="date", nullable=true),
 *   @OA\Property(property="created_at", type="string", format="date-time", nullable=true),
 *   @OA\Property(property="updated_at", type="string", format="date-time", nullable=true)
 * )
 *
 * @OA\Schema(
 *   schema="TaskCreate",
 *   type="object",
 *   required={"title"},
 *   @OA\Property(property="title", type="string", maxLength=255),
 *   @OA\Property(property="description", type="string", nullable=true),
 *   @OA\Property(property="status", type="string", enum={"pending","in_progress","done"}),
 *   @OA\Property(property="priority", type="string", enum={"low","medium","high"}),
 *   @OA\Property(property="due_date", type="string", format="date", nullable=true)
 * )
 *
 * @OA\Schema(
 *   schema="TaskUpdate",
 *   type="object",
 *   @OA\Property(property="title", type="string", maxLength=255),
 *   @OA\Property(property="description", type="string", nullable=true),
 *   @OA\Property(property="status", type="string", enum={"pending","in_progress","done"}),
 *   @OA\Property(property="priority", type="string", enum={"low","medium","high"}),
 *   @OA\Property(property="due_date", type="string", format="date", nullable=true)
 * )
 *
 * @OA\Schema(
 *   schema="ValidationError",
 *   type="object",
 *   @OA\Property(property="message", type="string"),
 *   @OA\Property(
 *     property="errors", type="object",
 *     additionalProperties=@OA\Schema(type="array", @OA\Items(type="string"))
 *   )
 * )
 */
class Schemas {}
