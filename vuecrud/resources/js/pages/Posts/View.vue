<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, usePage} from '@inertiajs/vue3';
import { BButton, BContainer } from 'bootstrap-vue-next';
import 'bootstrap/dist/css/bootstrap.css';
import 'bootstrap-vue-next/dist/bootstrap-vue-next.css';
import { computed } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Posts',
        href: '/posts/show',
    },
];
// const props = defineProps<{
//     posts: { 
//         id: number; 
//         title: string; 
//         body: string; 
//     }[];
// }>();
const props = defineProps({
  post: {
    type: Object,
    required: true,
    
    default: () => []
  }
});
// Safe computed property
const safePost = computed(() => props.post || { 
  title: 'Loading...', 
  body: 'Content is loading...' 
});
 console.log('Received post:', props.post); // Check browser console

</script>

<template>
    <Head title="Posts Show" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="container py-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">Posts</h2>
                    <Link  class="btn btn-success btn-sm" href="/posts/create">
                        <i class="fas fa-plus me-1"></i> back
                    </Link>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Body</th>
                                </tr>
                            </thead>
                            <tbody> 
                                <tr v-if="post" :key="post.id">
                               <td>{{ post?.title ?? '' }}</td>
                               <td>{{ post?.body ?? '' }}</td>
                              </tr>
                              <tr v-else>
                                 <td colspan="2" class="text-center">no post found</td>
                              </tr>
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
