import type { Project } from '@/types/project';
import { http } from './http';

// The values typed into the form.
export type ProjectFields = {
    title: string;
    description: string;
    category: string;
    project_url: string;
};

// No ID means a new project (POST). An ID means an edit (PATCH).
export async function saveProject(
    fields: ProjectFields,
    id: number | null,
): Promise<Project> {
    const response =
        id === null
            ? await http.post<Project>('/projects', fields)
            : await http.patch<Project>(`/projects/${id}`, fields);

    return response.data;
}

export async function deleteProject(id: number): Promise<void> {
    await http.delete(`/projects/${id}`);
}
