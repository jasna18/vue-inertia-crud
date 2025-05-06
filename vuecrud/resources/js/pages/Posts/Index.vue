<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, usePage, useForm } from '@inertiajs/vue3';
import { BButton, BContainer } from 'bootstrap-vue-next';
import 'bootstrap/dist/css/bootstrap.css';
import 'bootstrap-vue-next/dist/bootstrap-vue-next.css';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Posts',
        href: '/posts/index',
    },
];
const props = defineProps<{
    posts: { id: number; title: string; body: string }[];
}>();
const form = useForm({
  id:'',
  title: '',
  body: ''
});

function deleteItem(id: number) {
    if (confirm('Are you sure you want to delete this post?')) {
        // Call the delete method on the form with the post ID
        form.delete(route('posts.destroy', id), {
            preserveScroll: true,
            onSuccess: () => {
                // Optionally, you can show a success message or perform other actions here
                console.log('Post deleted successfully!');
            },
            onError: () => {
                // Handle error if needed
                console.error('Error deleting post!');
            },
        });
    }
}
</script>

<template>

    <Head title="Posts/" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container py-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Posts</h2>
                    <Link  class="btn btn-success btn-sm" href="/posts/create">
                        <i class="fas fa-plus me-1"></i> Create New Post
                    </Link>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="80px">Sl No</th>
                                    <th>Title</th>
                                    <th>Body</th>
                                    <th width="150px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Example row - replace with your data -->
                                <template v-if="posts && posts.length > 0">

                                <tr v-for="(post, index) in posts" :key="post.id">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ post.title }}</td>
                                    <td>{{ post.body }}</td>
                                    <td>
                                        <div class="btn-group btn-group-md">
                                            <!-- <Link class="btn btn-primary" :href="'/posts/' + post.id">
                                                <i class="fas fa-eye"></i> View
                                            </Link> -->
                                            <Link class="btn btn-sm btn-primary" :href="route('posts.show', { post: post.id })"
                                                ><i class="fas fa-eye"></i> View</Link>
        
                                            <Link class="btn btn-warning" :href="'/posts/' + post.id + '/edit'">
                                                <i class="fas fa-edit"></i> Edit
                                            </Link>
                                            <!-- <Link class="btn btn-warning" href="posts/{post.id}/edit">
                                                <i class="fas fa-edit"></i> Edit
                                            </Link> -->
                                            <button class="btn btn-danger" @click="() => deleteItem(post.id)">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                                 <template v-else>
                                    <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <div class="text-muted">No posts found</div>
                                    </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
<style scoped>
.table {
    font-size: 0.9rem;
}
.table th {
    font-weight: 600;
}
.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}
</style>
