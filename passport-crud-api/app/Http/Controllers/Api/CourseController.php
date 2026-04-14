<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Courses")]

class CourseController extends Controller
{
    #[OA\Get(
        path: "/api/courses",
        security: [["passport" => []]],
        summary: "Get all courses",
        responses: [
            new OA\Response(response: 200, description: "Success")
        ]
    )]
    public function index()
    {
        return response()->json(Course::all());
    }

    #[OA\Post(
        path: "/api/courses",
        security: [["passport" => []]],
        summary: "Create course",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["title", "description"],
                properties: [
                    new OA\Property(property: "title", type: "string"),
                    new OA\Property(property: "description", type: "string")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Created")
        ]
    )]
    public function store(Request $request)
    {
        return Course::create($request->all());
    }

    #[OA\Put(
        path: "/api/courses/{id}",
        security: [["passport" => []]],
        summary: "Update course",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true)
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["title", "description"],
                properties: [
                    new OA\Property(property: "title", type: "string"),
                    new OA\Property(property: "description", type: "string")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Updated successfully"),
            new OA\Response(response: 404, description: "Course not found")
        ]
    )]
    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $course->update($request->all());

        return $course;
    }

    #[OA\Delete(
        path: "/api/courses/{id}",
        security: [["passport" => []]],
        summary: "Delete course",
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true)
        ],
        responses: [
            new OA\Response(response: 200, description: "Deleted successfully"),
            new OA\Response(response: 404, description: "Course not found")
        ]
    )]
    public function destroy($id)
    {
        Course::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
